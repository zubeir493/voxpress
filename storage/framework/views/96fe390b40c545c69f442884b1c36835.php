<?php $__env->startSection('title', 'Available Books'); ?>

<?php $__env->startSection('content'); ?>
<?php $currency = config('audiobooks.currency', 'ETB'); ?>

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
    <div>
        <p class="text-[11px] uppercase tracking-[0.08em] text-forest font-semibold">Open Assignments</p>
        <h1 class="text-[28px] leading-tight tracking-[-0.025em] text-ink mt-1 font-semibold">Available Books</h1>
    </div>

    <a href="<?php echo e(route('narrator.workspace.index')); ?>"
       class="px-4 py-2 rounded-lg border border-line-strong/80 bg-surface hover:bg-mist/70 text-[13.5px] font-medium text-ink transition shadow-card self-start sm:self-auto">
        Go to My Studio &rarr;
    </a>
</div>

<?php if(! $canClaim && $activeBooks->isNotEmpty()): ?>
    <div class="mb-8 p-4 sm:p-5 rounded-xl bg-forest-wash/55 border border-forest-ring flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-card">
        <div>
            <p class="text-[11px] uppercase tracking-[0.06em] text-forest font-semibold">Current Active Assignment</p>
            <p class="text-[13.5px] text-ink mt-0.5 leading-snug">
                You are currently assigned to <strong class="font-semibold"><?php echo e($activeBooks->first()->title); ?></strong>
                <span class="text-ink-muted">(<?php echo e($activeBooks->first()->statusLabel()); ?>)</span>.
                Complete and get it approved to claim your next book.
            </p>
        </div>
        <a href="<?php echo e(route('narrator.workspace.index')); ?>"
           class="px-4 py-2 rounded-lg bg-forest hover:bg-forest-dark text-white text-[13px] font-medium shrink-0 transition shadow-card self-start sm:self-auto">
            Open Active Book
        </a>
    </div>
<?php endif; ?>

<?php if($availableBooks->isEmpty()): ?>
    <div class="bg-surface rounded-xl border border-line px-6 py-16 text-center shadow-card">
        <p class="text-[17px] font-semibold text-ink-muted">No open books right now</p>
        <p class="text-[13.5px] text-ink-subtle mt-1">Check back soon as new titles are published to the catalog.</p>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__currentLoopData = $availableBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="bg-surface rounded-xl border border-line overflow-hidden flex flex-col shadow-card hover:border-line-strong transition">
                
                <div class="aspect-[4/3] border-b border-line-soft overflow-hidden flex items-center justify-center relative <?php echo e($book->cover_url ? 'bg-mist' : $book->coverToneClasses()); ?>">
                    <?php if($book->cover_url): ?>
                        <img src="<?php echo e($book->cover_url); ?>" alt="<?php echo e($book->title); ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                        <span class="absolute left-4 inset-y-0 w-px bg-current opacity-15" aria-hidden="true"></span>
                        <div class="text-center px-8">
                            <span class="text-[20px] font-semibold tracking-[-0.02em] leading-[1.2] block"><?php echo e($book->title); ?></span>
                            <?php if($book->author): ?>
                                <span class="text-[12.5px] font-medium opacity-75 mt-2 block"><?php echo e($book->author); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="p-5 flex-1 flex flex-col">
                    <h2 class="text-[17px] font-semibold tracking-[-0.015em] text-ink leading-snug"><?php echo e($book->title); ?></h2>
                    <?php if($book->author): ?>
                        <p class="text-[13px] text-ink-muted mt-0.5"><?php echo e($book->author); ?></p>
                    <?php endif; ?>

                    <?php if($book->production_notes): ?>
                        <p class="text-[13px] text-ink-muted mt-3 line-clamp-2 leading-relaxed"><?php echo e($book->production_notes); ?></p>
                    <?php endif; ?>

                    <div class="mt-auto pt-5">
                        <div class="grid grid-cols-3 gap-2 py-3 border-y border-line-soft text-center">
                            <div>
                                <p class="text-[11px] font-medium text-ink-subtle">Pages</p>
                                <p class="text-[13px] font-semibold text-ink tabular-nums mt-0.5"><?php echo e(number_format($book->page_count)); ?></p>
                            </div>
                            <div>
                                <p class="text-[11px] font-medium text-ink-subtle">Rate / pg</p>
                                <p class="text-[13px] font-semibold text-ink tabular-nums mt-0.5"><?php echo e($currency); ?> <?php echo e(number_format($book->rate_per_page, 2)); ?></p>
                            </div>
                            <div>
                                <p class="text-[11px] font-medium text-ink-subtle">Payout</p>
                                <p class="text-[13px] font-semibold text-forest tabular-nums mt-0.5"><?php echo e($currency); ?> <?php echo e(number_format($book->total_payout, 2)); ?></p>
                            </div>
                        </div>

                        <form method="POST" action="<?php echo e(route('narrator.catalog.claim', $book)); ?>" class="mt-4">
                            <?php echo csrf_field(); ?>
                            <button type="submit" <?php if(! $canClaim): echo 'disabled'; endif; ?>
                                    class="w-full py-2.5 px-4 rounded-lg text-[13.5px] font-medium transition <?php echo e($canClaim ? 'bg-forest hover:bg-forest-dark text-white shadow-card' : 'bg-mist text-ink-subtle cursor-not-allowed border border-line'); ?>">
                                <?php echo e($canClaim ? 'Claim Book' : 'Finish Active Book First'); ?>

                            </button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <?php if($availableBooks->hasPages()): ?>
        <div class="mt-8"><?php echo e($availableBooks->links()); ?></div>
    <?php endif; ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Zubeyr\AppData\Local\envkit\projects\voxpress\resources\views/narrator/catalog/index.blade.php ENDPATH**/ ?>