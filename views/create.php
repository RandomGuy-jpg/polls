<?php

$db = pdo();
$error = '';
if($_SERVER['REQUEST_METHOD'] === 'POST') {
    $q = $_POST['question'];
    $labels = array_values(array_filter(array_map('trim', $_POST['options'] ?? [])));
    if($q === '' || count($labels) < 2) {
        $error = "Informe a pergunta e pelo menos 2 opções...";
    } else {
        $db->beginTransaction();
        try {
            $stmt = $db->prepare("INSERT INTO polls (question) VALUE (?)");
            $stmt->execute([$q]);
            $pollid = $db->lastInsertId();
            $stmt = $db->prepare("INSERT INTO poll_options (poll_id, label) VALUES (?, ?)");
            foreach($labels as $lbl) {
                $stmt->execute([$pollid, $lbl]);
            }
            $enq_ativa = $db->exec("UPDATE settings SET current_poll_id = $pollid WHERE id = 1");
            $db->commit();
            header("Location: results.php");
            exit;
        } catch(Throwable $e) {
            $db->rollBack();
            $error = "Erro ao criar enquete...";
        }
    }
}

if($error) { ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php } ?>

<div class="card">
    <div class="card-body">
        <form class="vstack gap-2" method="post">
            <div class="form-floating">
                <input type="text" id="question" name="question" class="form-control" placeholder="Pergunta" required>
                <label for="question">Pergunta</label>
            </div>
            <?php for($i =1; $i <= 5; $i++) { ?>
                <input type="text" name="options[]" placeholder="Opção <?= $i ?>" class="form-control">
            <?php } ?>
            <button class="btn btn-primary mt2" type="submit">Criar enquete</button>
        </form>
    </div>
</div>
<div class="mt-3">
    <a href="results.php" class="btn btn-primary btn-sm">Ver resultados</a>
    <a href="index.php" class="btn btn-outline-secondary btn-sm">Home</a>
</div>