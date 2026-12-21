<?php $__env->startSection('subhead'); ?>
<title>Profile Benifts</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
<div class="loader"></div>
<h2 class="intro-y text-lg font-medium mt-10 d-inline">Profile Benifts</h2>

<?php if($totalRecords > 0): ?>
    <!-- BEGIN: Data List -->
    <div class="intro-y col-span-12 overflow-auto lg:overflow-visible list-table">
        <table class="table table-report mt-2" aria-label="customer-list">
            <thead class="sticky-top">
                <tr>
                    <th class="whitespace-nowrap ">#</th>
                    <th class="whitespace-nowrap text-center">CHAT COMMISSION</th>
                    <th class="whitespace-nowrap text-center">CALL COMMISSION</th>
                    <th class="text-center whitespace-nowrap">PROFILE MONTHLY BOOST</th>
                    <th class="text-center whitespace-nowrap">PROFILE BENEFITS</th>
                    <th class="text-center whitespace-nowrap">ACTIONS</th>
                </tr>
            </thead>
            <tbody id="todo-list">
                <?php
                    $no = 0;
                ?>
                <?php $__currentLoopData = $profilelist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $boost): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $benefits = is_array($boost->profile_boost_benefits) ? $boost->profile_boost_benefits : json_decode($boost->profile_boost_benefits, true);
                    $benefitsString = is_array($benefits) ? implode(', ', $benefits) : $benefits;
                ?>
                    <tr class="intro-x">
                        <td><?php echo e(($page - 1) * 15 + ++$no); ?></td>
                        <td>
                            <div class="font-medium whitespace-nowrap text-center"><?php echo e($boost->chat_commission ? $boost->chat_commission : '--'); ?> %</div>
                        </td>
                        <td class="text-center"><?php echo e($boost->call_commission ? $boost->call_commission : '--'); ?> %</td>
                        <td class="text-center"><?php echo e($boost->profile_boost ? $boost->profile_boost : '--'); ?></td>
                        <td>
                            <div class="font-medium whitespace-nowrap text-center" style="cursor: pointer;" title="<?php echo e($benefitsString); ?>">
                                <?php echo e(Str::words($benefitsString, 10, '...')); ?>

                            </div>
                        </td>
                        <td class="table-report__action w-56">
                            <div class="flex justify-center items-center">
                            <a class="flex items-center mr-3 " href="<?php echo e(route('profile-boost', $boost->id)); ?>" aria-disabled="true"><i data-lucide="check-square" class="w-4 h-4 mr-1"></i>Edit</a>

                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <!-- END: Data List -->
    <!-- BEGIN: Pagination -->
    <?php if($totalRecords > 0): ?>
        <div class="d-inline text-slate-500 pagecount">Showing <?php echo e($start); ?> to <?php echo e($end); ?> of
            <?php echo e($totalRecords); ?> entries
        </div>
    <?php endif; ?>
    <div class="d-inline addbtn intro-y col-span-12">
        <nav class="w-full sm:w-auto sm:mr-auto">
            <ul class="pagination">
                <li class="page-item <?php echo e($page == 1 ? 'disabled' : ''); ?>">
                    <a class="page-link" href="<?php echo e(route('profile-list', ['page' => $page - 1])); ?>">
                        <i class="w-4 h-4" data-lucide="chevron-left"></i>
                    </a>
                </li>
                <?php for($i = 0; $i < $totalPages; $i++): ?>
                    <li class="page-item <?php echo e($page == $i + 1 ? 'active' : ''); ?> ">
                        <a class="page-link" href="<?php echo e(route('profile-list', ['page' => $i + 1])); ?>"><?php echo e($i + 1); ?></a>
                    </li>
                <?php endfor; ?>
                <li class="page-item <?php echo e($page == $totalPages ? 'disabled' : ''); ?>">
                    <a class="page-link" href="<?php echo e(route('profile-list', ['page' => $page + 1])); ?>">
                        <i class="w-4 h-4" data-lucide="chevron-right"></i>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
<?php else: ?>
    <div class="intro-y mt-5" style="height:100%">
        <div style="display:flex;align-items:center;height:100%;">
            <div style="margin:auto">
                <img src="build/assets/images/nodata.png" style="height:290px" alt="noData">
                <h3 class="text-center">No Data Available</h3>
            </div>
        </div>
    </div>
<?php endif; ?>
<!-- END: Pagination -->

<?php $__env->stopSection(); ?>

<?php $__env->startSection('script'); ?>
<script>
    jQuery.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    })
</script>
<?php if(Session::has('error')): ?>
<script type="text/javascript">
    toastr.options = {
        "closeButton": true,
        "progressBar": true
    }
    toastr.warning("<?php echo e(session('error')); ?>");
</script>
<?php endif; ?>
<script type="text/javascript">
    var spinner = $('.loader');
</script>
<script>
    $(window).on('load', function () {
        $('.loader').hide();
    })
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tdcatalog/public_html/astrology/resources/views/pages/profile-boost-list.blade.php ENDPATH**/ ?>