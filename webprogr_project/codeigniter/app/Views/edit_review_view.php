<div class="container py-5">
    <section class="surface-card p-4 p-lg-5">
        <div class="mb-4">
            <p class="text-uppercase text-muted small mb-2">Review update</p>
            <h1 class="section-title h3 mb-2">Edit Review</h1>
            <p class="text-muted mb-0">Adjust the rating or written feedback below while keeping the existing review submission flow intact.</p>
        </div>

        <?php if (isset($validation)): ?>
            <div class="alert alert-danger surface-card mb-4"><?= $validation->listErrors() ?></div>
        <?php endif; ?>

        <div class="surface-card p-3 p-lg-4 bg-light border">
            <form action="<?= base_url("update-review/{$review['id']}") ?>" method="post">
                <div class="mb-3">
                    <label for="rating" class="form-label">Rating</label>
                    <input type="number" class="form-control" id="rating" name="rating" value="<?= set_value('rating', $review['rating']) ?>" min="1" max="5" required>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label">Review</label>
                    <textarea class="form-control" id="message" name="review" rows="4" required><?= set_value('review', $review['review']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update Review</button>
            </form>
        </div>
    </section>
</div>
