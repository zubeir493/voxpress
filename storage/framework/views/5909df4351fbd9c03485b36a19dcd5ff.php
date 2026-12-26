<?php $__env->startSection('title', 'My Studio'); ?>

<?php $__env->startSection('content'); ?>
<?php $currency = config('audiobooks.currency', 'ETB'); ?>

<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
    <div>
        <p class="text-[11px] uppercase tracking-[0.08em] text-forest font-semibold">Narrator Workspace</p>
        <h1 class="text-[28px] leading-tight tracking-[-0.025em] text-ink mt-1 font-semibold">My Studio</h1>
    </div>

    <div class="bg-surface rounded-xl border border-line px-5 py-3.5 text-left sm:text-right shadow-card">
        <p class="text-[11px] uppercase tracking-[0.06em] text-ink-subtle font-semibold">Total Approved Earnings</p>
        <p class="text-[24px] leading-tight font-semibold tracking-[-0.02em] text-forest tabular-nums mt-0.5"><?php echo e($currency); ?> <?php echo e(number_format($totalEarned, 2)); ?></p>
    </div>
</div>


<div class="mb-12">
    <h2 class="text-[11px] uppercase tracking-[0.08em] text-ink-subtle font-semibold mb-3.5">Active Assignment</h2>

    <div class="space-y-6">
        <?php $__empty_1 = true; $__currentLoopData = $activeBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $latestSubmission = $book->submissions->first();
                $failedThisBook = (string) old('book_id') === (string) $book->id;
            ?>
            <div class="bg-surface rounded-xl border border-line p-6 sm:p-8 shadow-card">
                <div class="flex flex-col sm:flex-row gap-6">
                    <div class="w-24 h-36 rounded-lg overflow-hidden border border-line shrink-0 flex items-center justify-center relative <?php echo e($book->cover_url ? 'bg-mist' : $book->coverToneClasses()); ?>">
                        <?php if($book->cover_url): ?>
                            <img src="<?php echo e($book->cover_url); ?>" alt="<?php echo e($book->title); ?>" class="w-full h-full object-cover">
                        <?php else: ?>
                            <span class="absolute left-2 inset-y-0 w-px bg-current opacity-15" aria-hidden="true"></span>
                            <span class="text-[30px] font-semibold opacity-85"><?php echo e(Str::upper(Str::substr($book->title, 0, 1))); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-3">
                            <h3 class="text-[22px] font-semibold tracking-[-0.02em] text-ink leading-tight"><?php echo e($book->title); ?></h3>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11.5px] font-medium ring-1 ring-inset <?php echo e($book->statusBadgeClasses()); ?>">
                                <?php echo e($book->statusLabel()); ?>

                            </span>
                        </div>

                        <div class="flex flex-wrap items-center gap-x-5 gap-y-1 text-[13px] text-ink-muted mt-1.5">
                            <?php if($book->author): ?> <span><?php echo e($book->author); ?></span> <?php endif; ?>
                            <span class="tabular-nums"><?php echo e(number_format($book->page_count)); ?> pages</span>
                            <span class="tabular-nums"><?php echo e($currency); ?> <?php echo e(number_format($book->rate_per_page, 2)); ?> / page</span>
                            <span class="font-semibold text-forest tabular-nums">Payout: <?php echo e($currency); ?> <?php echo e(number_format($book->total_payout, 2)); ?></span>
                        </div>

                        <?php if($book->production_notes): ?>
                            <div class="mt-4 p-4 rounded-xl bg-canvas border border-line">
                                <p class="text-[11px] uppercase tracking-[0.06em] text-ink-subtle font-semibold">Production Notes</p>
                                <p class="text-[13.5px] text-ink-muted mt-1 leading-relaxed"><?php echo e($book->production_notes); ?></p>
                            </div>
                        <?php endif; ?>

                        
                        <?php if($book->status === \App\Models\Book::STATUS_REVISION_REQUESTED && $latestSubmission?->review_notes): ?>
                            <div class="mt-4 p-4 rounded-xl bg-crimson-wash border border-crimson-ring">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.06em] text-crimson">Revision Requested by Admin</p>
                                <p class="text-[13.5px] text-crimson-dark mt-1 leading-relaxed"><?php echo e($latestSubmission->review_notes); ?></p>
                            </div>
                        <?php endif; ?>

                        
                        <?php if($book->status === \App\Models\Book::STATUS_PENDING_REVIEW): ?>
                            <div class="mt-5 p-4 rounded-xl bg-forest-wash/75 border border-forest-ring space-y-2.5">
                                <div>
                                    <p class="text-[13.5px] font-semibold text-forest">Awaiting Admin Verification</p>
                                    <p class="text-[12.5px] text-forest/85 mt-0.5">
                                        Submitted <?php echo e($book->submitted_at?->diffForHumans()); ?>. You will receive a notification as soon as it is approved or if revisions are needed.
                                    </p>
                                </div>
                                <?php if($latestSubmission?->narrator_notes): ?>
                                    <div class="pt-2.5 border-t border-forest-ring/80">
                                        <p class="text-[11px] uppercase tracking-[0.06em] font-semibold text-forest/80">Delivery Notes</p>
                                        <p class="text-[13px] text-ink mt-1 whitespace-pre-line leading-relaxed"><?php echo e($latestSubmission->narrator_notes); ?></p>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        
                        <?php if($book->canBeSubmitted()): ?>
                            <form method="POST" action="<?php echo e(route('narrator.workspace.submit', $book)); ?>"
                                  class="mt-6 pt-6 border-t border-line-soft space-y-4">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="book_id" value="<?php echo e($book->id); ?>">
                                <div>
                                    <p class="text-[15.5px] font-semibold text-ink">
                                        <?php echo e($book->status === \App\Models\Book::STATUS_REVISION_REQUESTED ? 'Submit Revised Narration' : 'Mark Narration as Finished'); ?>

                                    </p>
                                    <p class="text-[12.5px] text-ink-muted mt-0.5">
                                        Send the audio files on Telegram first, then enter your delivery notes below to notify the admin for verification.
                                    </p>
                                </div>

                                <div>
                                    <label for="narrator_notes_<?php echo e($book->id); ?>" class="block text-[11px] font-semibold uppercase tracking-[0.06em] text-ink-subtle mb-1.5">
                                        Delivery Notes <span class="text-crimson">*</span>
                                    </label>
                                    <textarea id="narrator_notes_<?php echo e($book->id); ?>" name="narrator_notes" rows="3" required
                                              placeholder="Confirm you sent the audio on Telegram, plus chapter count, mastering details, or revision updates..."
                                              class="w-full px-3.5 py-2.5 rounded-lg border border-line-strong/90 bg-surface text-[13.5px] text-ink placeholder:text-ink-subtle/60 focus:outline-none focus:border-forest focus:ring-2 focus:ring-forest/15 transition"><?php echo e($failedThisBook ? old('narrator_notes') : ''); ?></textarea>
                                    <?php if($failedThisBook): ?>
                                        <?php $__errorArgs = ['narrator_notes'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-[12.5px] text-crimson mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                    <?php endif; ?>
                                </div>

                                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                                    <button type="submit" class="px-5 py-2.5 rounded-lg bg-forest hover:bg-forest-dark text-white text-[13.5px] font-medium transition shadow-card">
                                        Submit for Verification
                                    </button>

                                    <?php if($book->status === \App\Models\Book::STATUS_IN_PROGRESS): ?>
                                        <button type="submit" form="release-book-<?php echo e($book->id); ?>"
                                                onclick="return confirm('Release this book back to the catalog?')"
                                                class="text-[13px] font-medium text-ink-subtle hover:text-crimson underline underline-offset-4 transition">
                                            Release claim
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </form>

                            <?php if($book->status === \App\Models\Book::STATUS_IN_PROGRESS): ?>
                                <form id="release-book-<?php echo e($book->id); ?>" method="POST" action="<?php echo e(route('narrator.workspace.release', $book)); ?>" class="hidden">
                                    <?php echo csrf_field(); ?>
                                </form>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="bg-surface rounded-xl border border-line px-6 py-14 text-center shadow-card">
                <p class="text-[17px] font-semibold text-ink-muted">No active book</p>
                <p class="text-[13.5px] text-ink-subtle mt-1">Browse the open catalog to claim your next narration assignment.</p>
                <a href="<?php echo e(route('narrator.catalog.index')); ?>" class="inline-block mt-5 px-5 py-2.5 rounded-lg bg-forest hover:bg-forest-dark text-white text-[13.5px] font-medium transition shadow-card">
                    Browse Available Books
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>


<div>
    <h2 class="text-[11px] uppercase tracking-[0.08em] text-ink-subtle font-semibold mb-3.5">Completed &amp; Approved Books</h2>
    <div class="bg-surface rounded-xl border border-line divide-y divide-line-soft shadow-card overflow-hidden">
        <?php $__empty_1 = true; $__currentLoopData = $completedBooks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="px-5 py-4 flex items-center justify-between gap-4 hover:bg-canvas/50 transition">
                <div class="min-w-0">
                    <p class="text-[15px] font-semibold text-ink leading-snug truncate"><?php echo e($book->title); ?></p>
                    <p class="text-[12.5px] text-ink-muted mt-0.5 tabular-nums">
                        <?php echo e(number_format($book->page_count)); ?> pages &times; <?php echo e($currency); ?> <?php echo e(number_format($book->rate_per_page, 2)); ?>

                        <span class="mx-1 text-line-strong">&middot;</span>
                        <span>Approved <?php echo e($book->approved_at?->format('M j, Y')); ?></span>
                    </p>
                </div>
                <div class="text-right shrink-0">
                    <span class="text-[15px] font-semibold text-forest tabular-nums"><?php echo e($currency); ?> <?php echo e(number_format($book->total_payout, 2)); ?></span>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="px-5 py-12 text-center text-[13.5px] text-ink-subtle">
                Completed books will appear here once approved by the admin.
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Zubeyr\AppData\Local\envkit\projects\voxpress\resources\views/narrator/workspace/index.blade.php ENDPATH**/ ?>