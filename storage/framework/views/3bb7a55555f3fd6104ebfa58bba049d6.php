
<?php $__env->startSection('title', 'My Dashboard'); ?>

<?php $__env->startSection('sidebar'); ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header flex justify-between items-center">
    <div>
        <h1>👋 Welcome back, Paul</h1>
        <p>Track your learning journey and continue where you left off.</p>
    </div>
    <a href="<?php echo e(route('learner.courses.index')); ?>" class="btn btn-primary">Explore Courses</a>
</div>

<!-- Stats Row -->
<div class="grid grid-4 mb-6">
    <div class="stat-card">
        <div class="stat-icon" style="background:#eff6ff;">📚</div>
        <div>
            <div class="stat-value"><?php echo e($activeCourses); ?></div>
            <div class="stat-label">Active Courses</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#f0fdf4;">✅</div>
        <div>
            <div class="stat-value"><?php echo e($completedCourses); ?></div>
            <div class="stat-label">Completed</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fffbeb;">🏅</div>
        <div>
            <div class="stat-value"><?php echo e($earnedBadges); ?></div>
            <div class="stat-label">Badges Earned</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fdf4ff;">🎓</div>
        <div>
            <div class="stat-value"><?php echo e($certificates->count()); ?></div>
            <div class="stat-label">Certificates</div>
        </div>
    </div>
</div>

<div class="grid grid-2" style="gap:24px">
    <!-- Active Courses -->
    <div>
        <div class="flex justify-between items-center mb-4">
            <h2 style="font-size:18px;font-weight:700;">My Courses</h2>
            <a href="<?php echo e(route('learner.courses.index')); ?>" class="text-blue text-sm font-bold">+ Enroll More</a>
        </div>

        <?php if($enrollments->isEmpty()): ?>
        <div class="card" style="padding:40px;text-align:center;">
            <div style="font-size:48px;margin-bottom:12px;">📚</div>
            <p style="font-weight:600;margin-bottom:8px;">No courses yet</p>
            <p class="text-muted text-sm">Explore our catalog and start your learning journey.</p>
            <a href="<?php echo e(route('learner.courses.index')); ?>" class="btn btn-primary mt-3">Browse Courses</a>
        </div>
        <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:14px;">
            <?php $__currentLoopData = $enrollments->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enrollment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $progress = auth()->user()->getCourseProgress($enrollment->course); ?>
            <div class="card" style="padding:16px;">
                <div class="flex gap-3 items-center">
                    <div style="width:52px;height:52px;border-radius:12px;background:linear-gradient(135deg,var(--psu-blue),var(--psu-blue-light));display:flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">
                        <?php echo e($enrollment->course->category->icon ?? '📚'); ?>

                    </div>
                    <div style="flex:1;min-width:0;">
                        <div style="font-weight:700;font-size:14px;margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                            <?php echo e($enrollment->course->title); ?>

                        </div>
                        <div class="text-muted text-xs mb-2"><?php echo e($enrollment->course->category->name); ?></div>
                        <div class="progress-bar-wrap">
                            <div class="progress-bar-fill" style="width:<?php echo e($progress); ?>%"></div>
                        </div>
                        <div class="flex justify-between mt-1">
                            <span class="text-xs text-muted"><?php echo e($progress); ?>% complete</span>
                            <?php if($enrollment->status === 'completed'): ?>
                            <span class="pill pill-green" style="font-size:10px;">✓ Completed</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <a href="<?php echo e(route('learner.courses.learn', $enrollment->course)); ?>" class="btn btn-outline btn-sm" style="flex-shrink:0;">
                        <?php echo e($progress > 0 ? 'Continue' : 'Start'); ?>

                    </a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Right Column -->
    <div style="display:flex;flex-direction:column;gap:24px;">

        <!-- Progress Chart -->
        <?php if($enrollments->isNotEmpty()): ?>
        <div class="card">
            <div class="card-header">
                <span style="font-weight:700;">Progress Overview</span>
            </div>
            <div class="card-body" style="padding:20px;">
                <canvas id="progressChart" height="180"></canvas>
            </div>
        </div>
        <?php endif; ?>

        <!-- Recent Badges -->
        <div class="card">
            <div class="card-header">
                <span style="font-weight:700;">🏅 Recent Badges</span>
                <a href="<?php echo e(route('learner.badges.index')); ?>" class="text-blue text-sm font-bold">View All</a>
            </div>
            <div class="card-body" style="padding:16px;">
                <?php $recentBadges = auth()->user()->badges()->with('course')->orderBy('user_badges.earned_at','desc')->take(6)->get(); ?>
                <?php if($recentBadges->isEmpty()): ?>
                <div class="text-center" style="padding:20px;">
                    <div style="font-size:32px;margin-bottom:8px;">🔒</div>
                    <p class="text-muted text-sm">Complete modules to earn badges!</p>
                </div>
                <?php else: ?>
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;">
                    <?php $__currentLoopData = $recentBadges; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $badge): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="badge-card earned" style="padding:14px;">
                        <span class="badge-icon" style="font-size:32px;"><?php echo e($badge->icon); ?></span>
                        <div class="badge-name" style="font-size:11px;"><?php echo e($badge->name); ?></div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Certificates -->
        <?php if($certificates->isNotEmpty()): ?>
        <div class="card">
            <div class="card-header">
                <span style="font-weight:700;">🎓 Certificates</span>
                <a href="<?php echo e(route('learner.certificates.index')); ?>" class="text-blue text-sm font-bold">View All</a>
            </div>
            <div class="card-body" style="padding:16px;">
                <?php $__currentLoopData = $certificates->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cert): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex justify-between items-center" style="padding:10px 0;border-bottom:1px solid var(--border);">
                    <div>
                        <div style="font-weight:600;font-size:13px;"><?php echo e($cert->course->title); ?></div>
                        <div class="text-muted text-xs"><?php echo e($cert->issued_at->format('M d, Y')); ?> · #<?php echo e($cert->certificate_number); ?></div>
                    </div>
                    <a href="<?php echo e(route('learner.certificates.download', $cert)); ?>" class="btn btn-yellow btn-sm">⬇ PDF</a>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
<?php if($progressData->isNotEmpty()): ?>
const ctx = document.getElementById('progressChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($progressData->pluck('course')->map(fn($c) => strlen($c) > 20 ? substr($c,0,20).'…' : $c)); ?>,
        datasets: [{
            label: 'Progress %',
            data: <?php echo json_encode($progressData->pluck('progress')); ?>,
            backgroundColor: 'rgba(26,86,219,0.15)',
            borderColor: '#1a56db',
            borderWidth: 2,
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, max: 100, grid: { color: '#f1f5f9' }, ticks: { callback: v => v + '%' } },
            x: { grid: { display: false } }
        }
    }
});
<?php endif; ?>
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laravel\job_list\resources\views/dashboard.blade.php ENDPATH**/ ?>