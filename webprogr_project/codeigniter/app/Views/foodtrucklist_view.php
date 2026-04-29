<?php
$filterUrl = base_url('foodtrucks/filter');
$truckCount = is_array($foodTrucks ?? null) ? count($foodTrucks) : 0;
?>

<section class="py-4 py-lg-5">
    <style>
        .marketplace-hero {
            background: linear-gradient(135deg, rgba(175, 54, 71, 0.12), rgba(255, 248, 245, 0.95));
            border: 1px solid rgba(175, 54, 71, 0.14);
        }

        .marketplace-search-note {
            max-width: 42rem;
        }

        .marketplace-results .card {
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .marketplace-results .card:hover,
        .marketplace-results .card:focus-within {
            transform: translateY(-2px);
            box-shadow: 0 1rem 2rem rgba(33, 37, 41, 0.08);
        }
    </style>

    <div class="marketplace-hero rounded-4 p-4 p-lg-5 mb-4">
        <div class="row g-4 align-items-end">
            <div class="col-lg-8">
                <p class="text-uppercase text-muted fw-semibold small mb-2">Marketplace</p>
                <h1 class="display-6 fw-bold mb-3">Browse Food Trucks</h1>
                <p class="lead mb-2 marketplace-search-note">Search by name, location, or meal</p>
                <p class="text-muted mb-0">Compare local food trucks, inspect their current stops, and jump into a full profile before ordering.</p>
            </div>
            <div class="col-lg-4">
                <div class="bg-white rounded-4 border shadow-sm p-4">
                    <p class="text-muted text-uppercase small fw-semibold mb-2">Live catalogue</p>
                    <p class="display-6 fw-bold mb-1"><?= esc((string) $truckCount); ?></p>
                    <p class="text-muted mb-0">food trucks currently listed</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <form id="marketplaceFilterForm" action="<?= esc($filterUrl); ?>" method="get" class="row g-3 align-items-end">
                <div class="col-lg-9">
                    <label for="marketplaceSearch" class="form-label fw-semibold">Find a truck</label>
                    <input
                        type="search"
                        class="form-control form-control-lg"
                        id="marketplaceSearch"
                        name="search"
                        placeholder="Search by name, location, or meal"
                        aria-label="Search by name, location, or meal"
                    >
                </div>
                <div class="col-sm-6 col-lg-2">
                    <button type="submit" id="marketplaceFilterButton" class="btn btn-danger btn-lg w-100">Filter</button>
                </div>
                <div class="col-sm-6 col-lg-1">
                    <button type="reset" class="btn btn-outline-secondary btn-lg w-100">Clear</button>
                </div>
            </form>
        </div>
    </div>

    <div id="marketplaceResults" class="marketplace-results" aria-live="polite">
        <?= view('filtered_view', ['foodTrucks' => $foodTrucks ?? []]); ?>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var filterForm = document.getElementById('marketplaceFilterForm');
            var searchInput = document.getElementById('marketplaceSearch');
            var resultsContainer = document.getElementById('marketplaceResults');
            var filterButton = document.getElementById('marketplaceFilterButton');
            var filterUrl = <?= json_encode($filterUrl); ?>;

            if (!filterForm || !resultsContainer || !filterButton) {
                return;
            }

            function renderFilteredResults() {
                var query = new URLSearchParams(new FormData(filterForm)).toString();
                var requestUrl = filterUrl + (query ? '?' + query : '');

                filterButton.disabled = true;
                filterButton.textContent = 'Loading...';

                fetch(requestUrl, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(function (response) {
                        if (!response.ok) {
                            throw new Error('Request failed with status ' + response.status);
                        }

                        return response.text();
                    })
                    .then(function (html) {
                        resultsContainer.innerHTML = html;
                    })
                    .catch(function () {
                        resultsContainer.innerHTML = '<div class="alert alert-danger mb-0">The marketplace filter is temporarily unavailable. Please try again.</div>';
                    })
                    .finally(function () {
                        filterButton.disabled = false;
                        filterButton.textContent = 'Filter';
                    });
            }

            filterForm.addEventListener('submit', function (event) {
                event.preventDefault();
                renderFilteredResults();
            });

            filterForm.addEventListener('reset', function () {
                window.setTimeout(function () {
                    searchInput.value = '';
                    renderFilteredResults();
                }, 0);
            });
        });
    </script>
</section>
