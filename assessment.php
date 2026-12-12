<?php
require_once 'config.php';
require_login();

$uid = (int)$_SESSION['user_id'];
$msg = '';
$summary = [];

// Show the saved result after redirect
if (isset($_GET['completed']) && isset($_SESSION['assessment_summary'])) {
    $summary = $_SESSION['assessment_summary'];
    unset($_SESSION['assessment_summary']);
}

// Save quiz answers
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $questionIds = isset($_POST['question_ids'])
        ? array_unique(array_map('intval', $_POST['question_ids']))
        : [];

    if (count($questionIds) !== 50) {
        $msg = "Invalid quiz submission. Please start the assessment again.";
    } else {

        $sessionStmt = $conn->prepare(
            "INSERT INTO assessment_sessions (user_id) VALUES (?)"
        );
        $sessionStmt->bind_param("i", $uid);
        $sessionStmt->execute();
        $sessionId = $conn->insert_id;

        $scores = [];
        $checkStmt = $conn->prepare(
            "SELECT skill_id, correct_option
             FROM quiz_questions
             WHERE id = ? AND is_active = 1"
        );

        $saveAnswer = $conn->prepare(
            "INSERT INTO question_attempts
             (user_id, question_id, selected_option, is_correct, session_id)
             VALUES (?, ?, ?, ?, ?)"
        );

        foreach ($questionIds as $qid) {
            $selected = strtoupper(
                $_POST['answers'][$qid] ?? ''
            );

            if (!in_array($selected, ['A', 'B', 'C', 'D'], true)) {
                continue;
            }

            $checkStmt->bind_param("i", $qid);
            $checkStmt->execute();
            $question = $checkStmt->get_result()->fetch_assoc();

            if (!$question) {
                continue;
            }

            $skillId = (int)$question['skill_id'];
            $correct = ($selected === $question['correct_option']) ? 1 : 0;

            if (!isset($scores[$skillId])) {
                $scores[$skillId] = 0;
            }

            $scores[$skillId] += $correct;

            $saveAnswer->bind_param(
                "iisii",
                $uid,
                $qid,
                $selected,
                $correct,
                $sessionId
            );
            $saveAnswer->execute();
        }

        $resultStmt = $conn->prepare(
            "INSERT INTO assessment_results
             (user_id, skill_id, score, total_questions)
             VALUES (?, ?, ?, 5)"
        );

        $levelStmt = $conn->prepare(
            "INSERT INTO user_skills (user_id, skill_id, level)
             VALUES (?, ?, ?)
             ON DUPLICATE KEY UPDATE level = VALUES(level)"
        );

        $skillStmt = $conn->prepare(
            "SELECT name FROM skills WHERE id = ?"
        );

        foreach ($scores as $skillId => $correctCount) {
            $score = $correctCount * 20;
            $level = $correctCount;

            $resultStmt->bind_param(
                "iii",
                $uid,
                $skillId,
                $score
            );
            $resultStmt->execute();

            $levelStmt->bind_param(
                "iii",
                $uid,
                $skillId,
                $level
            );
            $levelStmt->execute();

            $skillStmt->bind_param("i", $skillId);
            $skillStmt->execute();
            $skill = $skillStmt->get_result()->fetch_assoc();

            $summary[] = [
                'name' => $skill['name'] ?? 'Skill',
                'score' => $score
            ];
        }

        $_SESSION['assessment_summary'] = $summary;

        header("Location: assessment.php?completed=1");
        exit;
    }
}

// Load randomized questions
$skills = $conn->query(
    "SELECT id, name FROM skills ORDER BY id"
);

$quiz = [];

while ($skill = $skills->fetch_assoc()) {
    $skillId = (int)$skill['id'];

    // First select questions not attempted by this student
    $stmt = $conn->prepare(
        "SELECT q.id, q.question, q.option_a, q.option_b,
                q.option_c, q.option_d
         FROM quiz_questions q
         WHERE q.skill_id = ?
           AND q.is_active = 1
           AND q.id NOT IN (
               SELECT question_id
               FROM question_attempts
               WHERE user_id = ?
           )
         ORDER BY RAND()
         LIMIT 5"
    );

    $stmt->bind_param("ii", $skillId, $uid);
    $stmt->execute();
    $questions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

    // If fewer than 5 unseen questions remain, fill with other questions
    if (count($questions) < 5) {
        $needed = 5 - count($questions);
        $usedIds = array_column($questions, 'id');

        $sql = "SELECT id, question, option_a, option_b,
                       option_c, option_d
                FROM quiz_questions
                WHERE skill_id = ? AND is_active = 1";

        if (!empty($usedIds)) {
            $sql .= " AND id NOT IN (" .
                implode(',', array_map('intval', $usedIds)) . ")";
        }

        $sql .= " ORDER BY RAND() LIMIT " . (int)$needed;

        $extra = $conn->query($sql);

        while ($row = $extra->fetch_assoc()) {
            $questions[] = $row;
        }
    }

    $quiz[] = [
        'name' => $skill['name'],
        'questions' => $questions
    ];
}

include 'header.php';
?>

<div class="card">
    <h2>Skill Assessment Quiz</h2>

    <?php if (!empty($summary)): ?>

        <h3>Assessment Results</h3>
        <p>Your scores for each skill are:</p>

        <table>
            <tr>
                <th>Skill</th>
                <th>Score</th>
                <th>Level</th>
            </tr>

            <?php foreach ($summary as $item): ?>
                <tr>
                    <td><?= e($item['name']) ?></td>
                    <td><?= (int)$item['score'] ?>/100</td>
                    <td>
                        <?php
                        $score = (int)$item['score'];
                        if ($score < 40) echo "Beginner";
                        elseif ($score < 60) echo "Developing";
                        elseif ($score < 80) echo "Good";
                        else echo "Strong";
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <p>
            <a href="analysis.php">View Skill Gap Report</a>
        </p>
        <p>
            <a href="careers.php">View Career Recommendations</a>
        </p>
        <p>
            <a href="assessment.php">Take Another Assessment</a>
        </p>

    <?php else: ?>

        <?php if ($msg): ?>
            <p class="error"><?= e($msg) ?></p>
        <?php endif; ?>

        <p>
            Answer 5 questions for each skill.
            Each correct answer carries 20 marks.
        </p>

        <form method="post">

            <?php foreach ($quiz as $group): ?>

                <h3><?= e($group['name']) ?></h3>

                <?php foreach ($group['questions'] as $q): ?>

                    <div style="margin-bottom:20px;">
                        <input
                            type="hidden"
                            name="question_ids[]"
                            value="<?= (int)$q['id'] ?>"
                        >

                        <p>
                            <strong>
                                <?= e($q['question']) ?>
                            </strong>
                        </p>

                        <?php foreach (['A' => 'option_a',
                                       'B' => 'option_b',
                                       'C' => 'option_c',
                                       'D' => 'option_d'] as $letter => $field): ?>

                            <label style="display:block; margin:6px 0;">
                                <input
                                    type="radio"
                                    name="answers[<?= (int)$q['id'] ?>]"
                                    value="<?= $letter ?>"
                                    required
                                >
                                <?= $letter ?>.
                                <?= e($q[$field]) ?>
                                </label>

                        <?php endforeach; ?>
                    </div>

                <?php endforeach; ?>

                <hr>

            <?php endforeach; ?>

            <button type="submit">Submit Assessment</button>

        </form>

    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>