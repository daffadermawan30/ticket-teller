<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="mb-4">
    <h4 class="mb-0">Global Search</h4>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form id="searchForm">
            <div class="row">
                <div class="col-md-8">
                    <input type="text" class="form-control form-control-lg" id="searchInput" name="q" placeholder="Search products, transactions, tickets, trains, routes..." value="<?= esc($_GET['q'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <select class="form-select form-select-lg" id="searchType" name="type">
                        <option value="all">All</option>
                        <option value="products">Products</option>
                        <option value="transactions">Transactions</option>
                        <option value="tickets">Tickets</option>
                        <option value="trains">Trains</option>
                        <option value="routes">Routes</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="bi bi-search"></i> Search
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div id="searchResults"></div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('searchForm').addEventListener('submit', function(e) {
    e.preventDefault();
    performSearch();
});

function performSearch() {
    const query = document.getElementById('searchInput').value;
    const type = document.getElementById('searchType').value;
    const resultsDiv = document.getElementById('searchResults');

    if (!query.trim()) {
        resultsDiv.innerHTML = '<div class="alert alert-info">Please enter a search term</div>';
        return;
    }

    resultsDiv.innerHTML = '<p class="text-center"><i class="bi bi-hourglass-split"></i> Searching...</p>';

    fetch('/api/search?q=' + encodeURIComponent(query) + '&type=' + type)
        .then(response => response.json())
        .then(data => {
            let html = '';
            const results = data.results;

            if (results.products && results.products.length > 0) {
                html += '<div class="card mb-3"><div class="card-header"><h5 class="mb-0">Products</h5></div><div class="card-body"><div class="list-group list-group-flush">';
                results.products.forEach(p => {
                    html += '<a href="/products/edit/' + p.id + '" class="list-group-item list-group-item-action"><strong>' + p.name + '</strong> - Rp ' + parseInt(p.price).toLocaleString('id-ID') + '</a>';
                });
                html += '</div></div></div>';
            }

            if (results.transactions && results.transactions.length > 0) {
                html += '<div class="card mb-3"><div class="card-header"><h5 class="mb-0">Transactions</h5></div><div class="card-body"><div class="list-group list-group-flush">';
                results.transactions.forEach(t => {
                    html += '<a href="/transactions/view/' + t.id + '" class="list-group-item list-group-item-action"><strong>' + t.transaction_code + '</strong> - ' + (t.customer_name || 'N/A') + ' - Rp ' + parseInt(t.total_amount).toLocaleString('id-ID') + '</a>';
                });
                html += '</div></div></div>';
            }

            if (results.tickets && results.tickets.length > 0) {
                html += '<div class="card mb-3"><div class="card-header"><h5 class="mb-0">Ticket Orders</h5></div><div class="card-body"><div class="list-group list-group-flush">';
                results.tickets.forEach(t => {
                    html += '<a href="/tickets/view/' + t.id + '" class="list-group-item list-group-item-action"><strong>' + t.booking_code + '</strong> - ' + t.passenger_name + '</a>';
                });
                html += '</div></div></div>';
            }

            if (results.trains && results.trains.length > 0) {
                html += '<div class="card mb-3"><div class="card-header"><h5 class="mb-0">Trains</h5></div><div class="card-body"><div class="list-group list-group-flush">';
                results.trains.forEach(t => {
                    html += '<a href="/trains/edit/' + t.id + '" class="list-group-item list-group-item-action"><strong>' + t.train_name + '</strong> (' + t.train_number + ')</a>';
                });
                html += '</div></div></div>';
            }

            if (results.routes && results.routes.length > 0) {
                html += '<div class="card mb-3"><div class="card-header"><h5 class="mb-0">Routes</h5></div><div class="card-body"><div class="list-group list-group-flush">';
                results.routes.forEach(r => {
                    html += '<a href="/routes/edit/' + r.id + '" class="list-group-item list-group-item-action"><strong>' + r.route_name + '</strong> (' + r.origin + ' - ' + r.destination + ')</a>';
                });
                html += '</div></div></div>';
            }

            if (!html) {
                html = '<div class="alert alert-warning">No results found for "' + query + '"</div>';
            }

            resultsDiv.innerHTML = html;
        })
        .catch(error => {
            resultsDiv.innerHTML = '<div class="alert alert-danger">Error performing search</div>';
        });
}

if (document.getElementById('searchInput').value) {
    performSearch();
}
</script>
<?= $this->endSection() ?>
