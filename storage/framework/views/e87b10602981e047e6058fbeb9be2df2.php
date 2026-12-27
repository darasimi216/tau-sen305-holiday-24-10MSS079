<?php $__env->startSection('title', 'Writing Desk'); ?>

<?php $__env->startSection('content'); ?>
    <section class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 mb-8 border-b-2 border-[#18362B]">
        <div>
            <h1 class="font-editorial text-3xl sm:text-4xl font-bold text-[#18362B]">Writing Desk</h1>
            <p class="text-sm text-[#5F584D] mt-1.5">
                Signed in as <span class="font-medium text-[#201E1B]"><?php echo e(auth()->user()->name); ?></span>. Manage your published pieces and private drafts.
            </p>
        </div>

        <a href="<?php echo e(route('posts.create')); ?>" class="folio-btn self-start sm:self-auto inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-[#18362B] text-[#FAF7F2] text-sm font-semibold hover:bg-[#11271F]">
            <span>New article</span>
        </a>
    </section>

    
    <div class="flex items-center gap-2 mb-6">
        <a href="<?php echo e(route('dashboard')); ?>" class="px-3.5 py-2 rounded-lg text-sm font-medium tabular-nums <?php echo e($statusFilter === '' ? 'bg-[#18362B] text-[#FAF7F2]' : 'bg-[#F1EAE0] text-[#5F584D] hover:text-[#201E1B]'); ?>">
            All (<?php echo e($counts['all']); ?>)
        </a>
        <a href="<?php echo e(route('dashboard', ['status' => 'published'])); ?>" class="px-3.5 py-2 rounded-lg text-sm font-medium tabular-nums <?php echo e($statusFilter === 'published' ? 'bg-[#18362B] text-[#FAF7F2]' : 'bg-[#F1EAE0] text-[#5F584D] hover:text-[#201E1B]'); ?>">
            Published (<?php echo e($counts['published']); ?>)
        </a>
        <a href="<?php echo e(route('dashboard', ['status' => 'draft'])); ?>" class="px-3.5 py-2 rounded-lg text-sm font-medium tabular-nums <?php echo e($statusFilter === 'draft' ? 'bg-[#18362B] text-[#FAF7F2]' : 'bg-[#F1EAE0] text-[#5F584D] hover:text-[#201E1B]'); ?>">
            Drafts (<?php echo e($counts['draft']); ?>)
        </a>
    </div>

    <div class="rounded-xl border border-[#DDD4C6] bg-white divide-y divide-[#DDD4C6]">
        <?php $__empty_1 = true; $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2.5 text-xs font-mono tabular-nums mb-1.5">
                        <span class="px-2 py-0.5 rounded <?php echo e($post->isPublished() ? 'bg-[#E3F1EA] text-[#18362B]' : 'bg-[#F9EBE4] text-[#9A3D1C]'); ?>">
                            <?php echo e(ucfirst($post->status)); ?>

                        </span>
                        <span class="text-[#5F584D]"><?php echo e($post->category->name); ?></span>
                        <span class="text-[#5F584D]">&middot;</span>
                        <span class="text-[#5F584D]"><?php echo e($post->comments_count); ?> <?php echo e(\Illuminate\Support\Str::plural('comment', $post->comments_count)); ?></span>
                        <span class="text-[#5F584D]">&middot;</span>
                        <span class="text-[#5F584D]">Updated <?php echo e($post->updated_at?->diffForHumans()); ?></span>
                    </div>

                    <a href="<?php echo e(route('posts.show', $post)); ?>" class="font-editorial text-xl font-bold text-[#18362B] hover:text-[#C4572F] transition-colors block truncate">
                        <?php echo e($post->title); ?>

                    </a>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <a href="<?php echo e(route('posts.show', $post)); ?>" class="folio-btn px-3 py-1.5 rounded-lg border border-[#DDD4C6] text-xs font-medium text-[#201E1B] hover:bg-[#F1EAE0]">
                        View
                    </a>
                    <a href="<?php echo e(route('posts.edit', $post)); ?>" class="folio-btn px-3 py-1.5 rounded-lg border border-[#DDD4C6] text-xs font-semibold text-[#18362B] hover:bg-[#F1EAE0]">
                        Edit
                    </a>
                    <form method="POST" action="<?php echo e(route('posts.destroy', $post)); ?>" data-confirm-delete>
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="folio-btn px-3 py-1.5 rounded-lg border border-[#DDD4C6] text-xs font-semibold text-[#9F2B1D] hover:bg-[#FDF2F0]">
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="p-10 text-center">
                <p class="font-editorial text-xl font-bold text-[#18362B]">No articles in this view yet</p>
                <p class="text-sm text-[#5F584D] mt-1.5">Start a new draft or publish an essay to Campus Folio.</p>
                <a href="<?php echo e(route('posts.create')); ?>" class="folio-btn inline-flex mt-5 px-4 py-2.5 rounded-lg bg-[#18362B] text-[#FAF7F2] text-sm font-semibold hover:bg-[#11271F]">
                    Write your first article
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php if($posts->hasPages()): ?>
        <div class="mt-8"><?php echo e($posts->links()); ?></div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home/ad/Documents/Flutter_Dev/Holiday assignment/Dara/tau-sen305-holiday-24-10mss079/resources/views/dashboard/index.blade.php ENDPATH**/ ?>