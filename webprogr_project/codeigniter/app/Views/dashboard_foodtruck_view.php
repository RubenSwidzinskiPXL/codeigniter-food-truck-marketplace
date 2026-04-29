<style>
    .owner-dashboard {
        display: grid;
        gap: 1.5rem;
    }

    .owner-dashboard__hero {
        display: grid;
        gap: 1rem;
        padding: 1.75rem;
        border-radius: 1.5rem;
        border: 1px solid rgba(31, 41, 51, 0.08);
        background: linear-gradient(135deg, rgba(183, 72, 54, 0.12), rgba(255, 255, 255, 0.96));
    }

    .owner-dashboard__eyebrow {
        margin: 0;
        color: #7e2d24;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .owner-dashboard__hero h1 {
        margin: 0;
    }

    .owner-dashboard__hero p {
        max-width: 48rem;
        margin: 0;
        color: #566370;
        font-size: 1rem;
    }

    .owner-dashboard__summary {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .owner-dashboard__badge {
        display: inline-flex;
        align-items: center;
        padding: 0.5rem 0.85rem;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(31, 41, 51, 0.08);
        color: #1f2933;
        font-size: 0.92rem;
        font-weight: 600;
    }

    .owner-dashboard__grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1rem;
    }

    .surface-card.owner-dashboard__card {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
        height: 100%;
        padding: 1.5rem;
        border-radius: 1.25rem;
        border: 1px solid rgba(31, 41, 51, 0.08);
        background: rgba(255, 255, 255, 0.94);
        box-shadow: 0 16px 32px rgba(31, 41, 51, 0.08);
    }

    .owner-dashboard__card h2 {
        margin: 0;
        font-size: 1.25rem;
    }

    .owner-dashboard__card p {
        margin: 0;
        color: #566370;
        flex-grow: 1;
    }

    .owner-dashboard__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    @media (max-width: 767.98px) {
        .owner-dashboard__hero,
        .surface-card.owner-dashboard__card {
            padding: 1.25rem;
        }
    }
</style>

<main class="container py-5">
    <?php if (isset($success)) : ?>
        <div class="alert alert-success">
            <?= $success ?>
        </div>
    <?php endif; ?>

    <section class="owner-dashboard">
        <div class="owner-dashboard__hero">
            <p class="owner-dashboard__eyebrow">Food Truck Owner Tools</p>
            <h1>Owner Dashboard</h1>
            <p>Keep your truck page, meals, orders, customer conversations, and performance checks in one place. This keeps the existing tools intact, but presents them with clearer priorities for day-to-day owner work.</p>
            <div class="owner-dashboard__summary" aria-label="Owner dashboard highlights">
                <span class="owner-dashboard__badge">Manage truck details</span>
                <span class="owner-dashboard__badge">Update menu items</span>
                <span class="owner-dashboard__badge">Review incoming orders</span>
            </div>
        </div>

        <div class="owner-dashboard__grid">
            <article class="surface-card owner-dashboard__card">
                <h2>My Food Truck Page</h2>
                <p>Review the storefront customers see and keep truck details current.</p>
                <div class="owner-dashboard__actions">
                    <a href="<?= base_url('foodtruck/view'); ?>" class="btn btn-primary">Go to My Food Truck Page</a>
                </div>
            </article>

            <article class="surface-card owner-dashboard__card">
                <h2>My Food Truck Meals</h2>
                <p>Open your meal management view to add listings, adjust pricing, and maintain your menu.</p>
                <div class="owner-dashboard__actions">
                    <a href="<?= base_url('foodtruck/viewMeals'); ?>" class="btn btn-primary">Go to My Food Truck Meals</a>
                </div>
            </article>

            <article class="surface-card owner-dashboard__card">
                <h2>My Food Truck Orders</h2>
                <p>Track active demand and handle order follow-up from one operational queue.</p>
                <div class="owner-dashboard__actions">
                    <a href="<?= base_url('order/viewOrders'); ?>" class="btn btn-primary">Go to My Food Truck Orders</a>
                </div>
            </article>

            <article class="surface-card owner-dashboard__card">
                <h2>Chat Overview</h2>
                <p>Open customer conversations quickly when someone needs clarification before or after purchase.</p>
                <div class="owner-dashboard__actions">
                    <?php $userId = session()->get('user_id'); ?>
                    <a href="/chatoverview" class="btn btn-primary">Open Chat Overview</a>
                </div>
            </article>

            <article class="surface-card owner-dashboard__card">
                <h2>My Food Truck Statistics</h2>
                <p>Check performance trends and keep an eye on what is working across your truck listing and menu.</p>
                <div class="owner-dashboard__actions">
                    <a href="<?= base_url('statistics'); ?>" class="btn btn-primary">Go to My Food Truck Statistics</a>
                </div>
            </article>
        </div>
    </section>
</main>
