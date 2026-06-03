<div class="position-fixed bottom-0 end-0 p-3">
    <div class="card shadow-sm">
        <div class="card-body">
            <div class="fw-semibold mb-3">
                <?= $data['poll']['question']; ?>
            </div>
            <?php if(has_voted($data['poll']['id'])): ?>
                <div class="alert alert-success py-2">
                    Já votou fih
                </div>
            <?php else: ?>
                <form action="vote.php" method="post" class="vstack gap-2">
                    <input type="hidden" name="poll_id" value="<?= $data['poll']['id']; ?>">
                    <?php foreach ($data['options'] as $o): ?>
                        <div class="form-check mb-1">
                            <input type="radio" class="form-check-input" name="option_id" id="opt<?= (int)$o['id'] ?>" value="<?= (int)$o['id']?>">
                            <label for="opt<?= (int)$o['id'] ?>" class="form-check-label">
                                <?= $o['label']; ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                    <button type="submit" class="btn btn-sm btn-primary mt-2 w-100">Votar</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>