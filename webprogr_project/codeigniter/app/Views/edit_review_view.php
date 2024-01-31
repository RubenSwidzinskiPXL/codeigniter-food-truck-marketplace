
<div class="container mt-4">
    <h2>Edit Review</h2>
    <?php if (isset($validation)): ?>
        <div class="alert alert-danger"><?= $validation->listErrors() ?></div>
    <?php endif; ?>

    <form action="<?= base_url("update-review/{$review['id']}") ?>" method="post">
        <div class="mb-3">
            <label for="rating" class="form-label">Rating</label>
            <input type="number" class="form-control" id="rating" name="rating" value="<?= set_value('rating', $review['rating']) ?>" min="1" max="5" required>
        </div>

        <div class="mb-3">
            <label for="comment" class="form-label">Review</label>
            <textarea class="form-control" id="message" name="review" rows="4" required><?= set_value('review', $review['review']) ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Review</button>
    </form>
</div>