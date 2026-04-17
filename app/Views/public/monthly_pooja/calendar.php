<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>

<!-- Page Header -->
<section class="page-header py-4" style="background: linear-gradient(135deg, #7B1E1E 0%, #C96A2B 100%);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="text-white mb-1" style="font-family: 'Cinzel', serif;">My Monthly Pooja Schedule</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-warning">Home</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url('monthly-pooja') ?>" class="text-warning">Monthly Pooja</a></li>
                        <li class="breadcrumb-item active text-white-50">My Schedule</li>
                    </ol>
                </nav>
            </div>
            <div class="col-auto">
                <a href="<?= site_url('monthly-pooja') ?>" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-plus-circle me-1"></i>Browse Plans
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Flash Messages -->
<?= $this->include('partials/alerts') ?>

<section class="py-5">
    <div class="container">

        <?php if (empty($bookings)): ?>
        <!-- Empty State -->
        <div class="text-center py-5">
            <i class="bi bi-calendar-x display-1 text-muted d-block mb-3"></i>
            <h3 class="h4 mb-2">No Subscriptions Yet</h3>
            <p class="text-muted mb-4">
                You have not subscribed to any monthly pooja plans. Browse our plans and subscribe to receive regular blessings.
            </p>
            <a href="<?= site_url('monthly-pooja') ?>" class="btn btn-temple btn-lg">
                <i class="bi bi-calendar-plus me-2"></i>Browse Monthly Pooja Plans
            </a>
        </div>

        <?php else: ?>
        <div class="row g-4">

            <!-- Current Month Calendar -->
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm">
                    <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #7B1E1E 0%, #C96A2B 100%);">
                        <h5 class="mb-0" style="font-family: 'Cinzel', serif;">
                            <i class="bi bi-calendar3 me-2"></i><?= date('F Y') ?>
                        </h5>
                    </div>
                    <div class="card-body p-3">
                        <?php
                        // Build a simple CSS grid calendar for the current month
                        $today      = new \DateTime();
                        $year       = (int) $today->format('Y');
                        $month      = (int) $today->format('m');
                        $daysInMonth = (int) $today->format('t');
                        $firstDay   = (int) (new \DateTime("$year-$month-01"))->format('N'); // 1=Mon … 7=Sun
                        $todayDay   = (int) $today->format('j');

                        // Collect booking dates for this month
                        $bookedDays = [];
                        foreach ($bookings as $booking) {
                            $bDate = new \DateTime($booking['booking_date']);
                            if ((int) $bDate->format('Y') === $year && (int) $bDate->format('n') === $month) {
                                $bookedDays[(int) $bDate->format('j')] = $booking['plan_name'];
                            }
                        }
                        ?>

                        <!-- Day-of-week headers -->
                        <div class="calendar-grid mb-1">
                            <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $dow): ?>
                            <div class="calendar-cell calendar-header text-center small fw-semibold text-muted py-1">
                                <?= $dow ?>
                            </div>
                            <?php endforeach; ?>

                            <!-- Empty cells before first day -->
                            <?php for ($i = 1; $i < $firstDay; $i++): ?>
                            <div class="calendar-cell"></div>
                            <?php endfor; ?>

                            <!-- Day cells -->
                            <?php for ($day = 1; $day <= $daysInMonth; $day++): ?>
                            <?php
                            $isToday  = ($day === $todayDay);
                            $isBooked = isset($bookedDays[$day]);
                            $cellClass = 'calendar-cell text-center py-2 rounded';
                            if ($isToday)  $cellClass .= ' bg-temple text-white fw-bold';
                            if ($isBooked && ! $isToday) $cellClass .= ' bg-warning-subtle fw-semibold';
                            ?>
                            <div class="<?= $cellClass ?>"
                                 <?= $isBooked ? 'title="' . esc($bookedDays[$day]) . '"' : '' ?>>
                                <?= $day ?>
                                <?php if ($isBooked): ?>
                                <span class="d-block" style="font-size:0.5rem; line-height:1;">●</span>
                                <?php endif; ?>
                            </div>
                            <?php endfor; ?>
                        </div>

                        <!-- Legend -->
                        <div class="d-flex gap-3 mt-3 small text-muted">
                            <span><span class="badge bg-temple me-1">&nbsp;</span>Today</span>
                            <span><span class="badge bg-warning text-dark me-1">&nbsp;</span>Pooja Day</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Subscription List -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-semibold">
                            <i class="bi bi-list-check me-2" style="color:#7B1E1E;"></i>
                            Upcoming Pooja Dates
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">Plan</th>
                                        <th>Schedule</th>
                                        <th>Offering Date</th>
                                        <th>Status</th>
                                        <th class="pe-4">Ref</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php foreach ($bookings as $booking): ?>
                                <?php
                                $statusMap = [
                                    'pending'   => ['badge' => 'bg-warning text-dark', 'label' => 'Pending'],
                                    'approved'  => ['badge' => 'bg-success',           'label' => 'Approved'],
                                    'rejected'  => ['badge' => 'bg-danger',            'label' => 'Rejected'],
                                    'completed' => ['badge' => 'bg-secondary',         'label' => 'Completed'],
                                    'cancelled' => ['badge' => 'bg-dark',              'label' => 'Cancelled'],
                                ];
                                $s = $statusMap[$booking['status']] ?? ['badge' => 'bg-secondary', 'label' => ucfirst($booking['status'])];
                                ?>
                                <tr>
                                    <td class="ps-4 fw-semibold"><?= esc($booking['plan_name']) ?></td>
                                    <td class="text-muted small"><?= esc($booking['plan_schedule']) ?></td>
                                    <td>
                                        <i class="bi bi-calendar-event me-1 text-temple"></i>
                                        <?= esc(date('d M Y', strtotime($booking['booking_date']))) ?>
                                    </td>
                                    <td>
                                        <span class="badge <?= $s['badge'] ?>"><?= $s['label'] ?></span>
                                    </td>
                                    <td class="pe-4">
                                        <a href="<?= site_url('my-bookings') ?>"
                                           class="small text-decoration-none" style="color:#7B1E1E;">
                                            <?= esc($booking['reference']) ?>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Quick link to all bookings -->
                <div class="mt-3 text-end">
                    <a href="<?= site_url('my-bookings') ?>" class="btn btn-outline-temple btn-sm">
                        <i class="bi bi-list-ul me-1"></i>View All My Bookings
                    </a>
                </div>
            </div>

        </div>
        <?php endif; ?>

    </div>
</section>

<style>
.calendar-grid {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 2px;
}
.calendar-cell {
    min-height: 36px;
    font-size: 0.85rem;
}
.bg-temple {
    background-color: #7B1E1E !important;
}
.text-temple {
    color: #7B1E1E !important;
}
.btn-outline-temple {
    color: #7B1E1E;
    border-color: #7B1E1E;
}
.btn-outline-temple:hover {
    background-color: #7B1E1E;
    color: #fff;
}
</style>

<?= $this->endSection() ?>
