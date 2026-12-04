
<?php
$this->load->view('admin/layouts/header');
$this->load->view('admin/layouts/sidebar');
?>

<div class="main-wrapper">

    <!-- TOP NAVBAR -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light d-lg-none" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div>
                <strong>Dashboard</strong>
                <div class="page-subtitle">Welcome back to Smart Library</div>
            </div>
        </div>

        <div class="profile">
            <div class="text-end d-none d-sm-block">
                <div class="fw-bold small">
                    <?= html_escape($admin_name ?? 'Library Admin') ?>
                </div>
                <small class="text-muted">Administrator</small>
            </div>
            <div class="profile-icon">
                <i class="fas fa-user"></i>
            </div>
        </div>
    </div>

    <main class="content">

        <!-- PAGE HEADING -->
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
            <div>
                <h2 class="page-title mb-1">Library Overview</h2>
                <p class="page-subtitle">Manage your library from one place.</p>
            </div>
            <a href="<?= base_url('admin/books/add') ?>" class="btn btn-add">
                <i class="fas fa-plus me-2"></i>Add New Book
            </a>
        </div>

        <!-- STATISTICS -->
        <div class="row g-3 mb-4">

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-top">
                        <p>Total Books</p>
                        <div class="stat-icon" style="background:#e9f1ff;color:#3275d9">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                    <h3><?= number_format($stats['total_books'] ?? 0) ?></h3>
                    <p>Registered book copies</p>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-top">
                        <p>Available Books</p>
                        <div class="stat-icon" style="background:#e5f8ed;color:#20a05a">
                            <i class="fas fa-book-open"></i>
                        </div>
                    </div>
                    <h3><?= number_format($stats['available_books'] ?? 0) ?></h3>
                    <p>Copies available for issue</p>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-top">
                        <p>Issued Books</p>
                        <div class="stat-icon" style="background:#fff2df;color:#e69a27">
                            <i class="fas fa-bookmark"></i>
                        </div>
                    </div>
                    <h3><?= number_format($stats['issued_books'] ?? 0) ?></h3>
                    <p>Currently issued copies</p>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-top">
                        <p>Total Members</p>
                        <div class="stat-icon" style="background:#f2eaff;color:#9255cf">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                    <h3><?= number_format($stats['total_members'] ?? 0) ?></h3>
                    <p>Registered library members</p>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-top">
                        <p>Overdue Books</p>
                        <div class="stat-icon" style="background:#ffeaea;color:#e14b4b">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <h3><?= number_format($stats['overdue_books'] ?? 0) ?></h3>
                    <p>Past due date</p>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-top">
                        <p>Pending Fine</p>
                        <div class="stat-icon" style="background:#fff4df;color:#d18a16">
                            <i class="fas fa-wallet"></i>
                        </div>
                    </div>
                    <h3>₹<?= number_format($stats['pending_fine'] ?? 0, 2) ?></h3>
                    <p>Unpaid fine amount</p>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-top">
                        <p>Active Members</p>
                        <div class="stat-icon" style="background:#e5f7f7;color:#159b9b">
                            <i class="fas fa-user-check"></i>
                        </div>
                    </div>
                    <h3><?= number_format($stats['active_members'] ?? 0) ?></h3>
                    <p>Currently active members</p>
                </div>
            </div>

            <div class="col-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-top">
                        <p>Fine Collected</p>
                        <div class="stat-icon" style="background:#f0ebff;color:#7556ce">
                            <i class="fas fa-indian-rupee-sign"></i>
                        </div>
                    </div>
                    <h3>₹<?= number_format($stats['collected_fine'] ?? 0, 2) ?></h3>
                    <p>Total paid fines</p>
                </div>
            </div>

        </div>

        <!-- CHARTS -->
        <div class="row g-3 mb-4">

            <div class="col-lg-8">
                <div class="panel">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h6 class="panel-title mb-1">Library Activity</h6>
                            <small class="text-muted">Monthly issue and return statistics</small>
                        </div>
                        <span class="badge bg-light text-dark">This Year</span>
                    </div>
                    <div style="height:280px">
                        <canvas id="activityChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="panel">
                    <h6 class="panel-title mb-1">Book Availability</h6>
                    <small class="text-muted">Current stock distribution</small>
                    <div style="height:240px" class="mt-3">
                        <canvas id="availabilityChart"></canvas>
                    </div>
                    <div class="d-flex justify-content-around mt-3 small">
                        <span><i class="fas fa-circle text-success me-1"></i>Available</span>
                        <span><i class="fas fa-circle text-warning me-1"></i>Issued</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- RECENT ISSUES -->
        <div class="row g-3 mb-4">

            <div class="col-12">
                <div class="panel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="panel-title mb-1">Recent Book Issues</h6>
                            <small class="text-muted">Latest library transactions</small>
                        </div>
                        <a href="<?= base_url('admin/bookissues') ?>"
                           class="text-primary small text-decoration-none">
                            View All <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>BOOK</th>
                                    <th>MEMBER</th>
                                    <th>ISSUE DATE</th>
                                    <th>DUE DATE</th>
                                    <th>FINE</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recent_issues)): ?>
                                    <?php foreach($recent_issues as $issue): ?>
                                    <tr>
                                        <td class="fw-semibold">
                                            <?= html_escape($issue->book_title) ?>
                                        </td>
                                        <td><?= html_escape($issue->member_name) ?></td>
                                        <td><?= date('d M Y', strtotime($issue->issue_date)) ?></td>
                                        <td><?= date('d M Y', strtotime($issue->due_date)) ?></td>
                                        <td>₹<?= number_format($issue->fine_amount, 2) ?></td>
                                        <td>
                                            <?php if($issue->status == 'returned'): ?>
                                                <span class="status status-green">Returned</span>
                                            <?php elseif($issue->due_date < date('Y-m-d')): ?>
                                                <span class="status status-red">Overdue</span>
                                            <?php else: ?>
                                                <span class="status status-yellow">Issued</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            No recent transactions found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>

        <!-- BOOK STOCK -->
        <div class="row g-3">
            <div class="col-12">
                <div class="panel">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="panel-title mb-1">Recently Added Books</h6>
                            <small class="text-muted">Latest additions to the collection</small>
                        </div>
                        <a href="<?= base_url('admin/books') ?>"
                           class="text-primary small text-decoration-none">
                            Manage Books <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>BOOK TITLE</th>
                                    <th>AUTHOR</th>
                                    <th>CATEGORY</th>
                                    <th>ISBN</th>
                                    <th>TOTAL COPIES</th>
                                    <th>AVAILABLE</th>
                                    <th>LOCATION</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($recent_books)): ?>
                                    <?php foreach($recent_books as $book): ?>
                                    <tr>
                                        <td class="fw-semibold">
                                            <?= html_escape($book->title) ?>
                                        </td>
                                        <td><?= html_escape($book->author) ?></td>
                                        <td><?= html_escape($book->category) ?></td>
                                        <td><?= html_escape($book->isbn) ?></td>
                                        <td><?= (int)$book->total_copies ?></td>
                                        <td>
                                            <span class="status <?= $book->available_copies > 0 ? 'status-green' : 'status-red' ?>">
                                                <?= (int)$book->available_copies ?>
                                            </span>
                                        </td>
                                        <td><?= html_escape($book->shelf_location) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">
                                            No books found.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
}

const months = <?= json_encode($chart_months ?? []) ?>;
const issueData = <?= json_encode($chart_issues ?? []) ?>;
const returnData = <?= json_encode($chart_returns ?? []) ?>;

new Chart(document.getElementById('activityChart'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [
            {
                label: 'Books Issued',
                data: issueData,
                borderColor: '#3275d9',
                backgroundColor: 'rgba(50,117,217,.10)',
                fill: true,
                tension: .4
            },
            {
                label: 'Books Returned',
                data: returnData,
                borderColor: '#20a05a',
                backgroundColor: 'rgba(32,160,90,.08)',
                fill: true,
                tension: .4
            }
        ]
    },
    options: {
        maintainAspectRatio: false,
        responsive: true
    }
});

new Chart(document.getElementById('availabilityChart'), {
    type: 'doughnut',
    data: {
        labels: ['Available', 'Issued'],
        datasets: [{
            data: [
                <?= (int)($stats['available_books'] ?? 0) ?>,
                <?= (int)($stats['issued_books'] ?? 0) ?>
            ],
            backgroundColor: ['#20a05a', '#f0b544'],
            borderWidth: 0
        }]
    },
    options: {
        maintainAspectRatio: false,
        cutout: '72%',
        plugins: {
            legend: { display: false }
        }
    }
});
</script>

<?php $this->load->view('admin/layouts/footer'); ?>
