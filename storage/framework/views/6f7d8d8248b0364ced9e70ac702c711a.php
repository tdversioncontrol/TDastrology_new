<?php $__env->startSection('subhead'); ?>
    <title>Puja Order List</title>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('subcontent'); ?>
<style>
    span.select2-dropdown.select2-dropdown--below {
        height: 105px;
        overflow-y: auto;
    }
</style>
    <div class="loader"></div>
    <h2 class="intro-y text-lg font-medium mt-10 d-inline">Puja Order List</h2>
    <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 flex flex-wrap sm:flex-nowrap items-center mt-2">
            <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-0">
            </div>

             <!-- Separate Date Range Filter Form -->
             <div class="w-full sm:w-auto mt-3 sm:mt-0 sm:ml-auto md:ml-auto">
                <form action="<?php echo e(route('puja-order-list')); ?>" method="GET" enctype="multipart/form-data" id="filterForm">
                    <!-- From Date -->
                    <label for="from_date" class="font-bold">From :</label>
                    <input type="date" name="from_date" value="<?php echo e($from_date ?? ''); ?>" class="form-control w-56 box mr-2">

                    <!-- To Date -->
                    <label for="to_date" class="font-bold">To :</label>
                    <input type="date" name="to_date" value="<?php echo e($to_date ?? ''); ?>" class="form-control w-56 box mr-2">

                    <button class="btn btn-primary shadow-md mr-2">Filter</button>
                    <button type="button" id="clearButton" class="btn btn-secondary">
                        <i data-lucide="x"  class="w-4 h-4 mr-1"></i> Clear
                    </button>
                </form>
              </div>
        </div>
        
    </div>
    <?php if($totalRecords > 0): ?>
        <!-- BEGIN: Data List -->
        <div class="intro-y col-span-12 overflow-auto lg:overflow-visible list-table">
            <table class="table table-report mt-2" aria-label="customer-list">
                <thead class="sticky-top">
                    <tr>
                        <th class="whitespace-nowrap">#</th>
                        <th class="whitespace-nowrap">Astrologer</th>
                        <th class="whitespace-nowrap">User </th>
                        <th class="text-center whitespace-nowrap">Contact</th>
                        <th class="text-center whitespace-nowrap">Address</th>
                        <th class="text-center whitespace-nowrap">Puja</th>
                        <th>Puja Images</th>
                        <th class="text-center whitespace-nowrap">Package</th>
                        <th class="text-center whitespace-nowrap">Price</th>
                        <th class="text-center whitespace-nowrap">Date</th>
                        <th class="text-center whitespace-nowrap">Status</th>

                    </tr>
                </thead>
                <tbody id="todo-list">
                    <?php
                        $no = 0;
                    ?>
                        <?php $__currentLoopData = $pujaOrderlist; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="intro-x">
                                <td><?php echo e(($page - 1) * 15 + ++$no); ?></td>
                                <td>
                                    <div class="font-medium whitespace-nowrap" id="pujaOrder"  style="width: 150px;">
                                            <div>
                                            <select class="form-control select2 assignPuja" name="astrologerId" data-id="<?php echo e($order->id); ?>">
                                                <option value="" disabled selected required>--Select User--</option>
                                                <?php $__currentLoopData = $astrologers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $astrologerName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <option value="<?php echo e($astrologerName->id); ?>" <?php echo e($order->astrologer_id == $astrologerName->id ? 'selected' : ''); ?>>
                                                    <?php echo e($astrologerName->name); ?>

                                                </option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </select>

                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                <div class="flex items-center">

                                            <div class="image-fit zoom-in" style="height:2.3rem;width:2.3rem;">

                                                <?php if(@$order->astrologer->profileImage!=null): ?>
                                                <img class="rounded-full cursor-pointer"
                             src="<?php echo e(Str::startsWith( @$order->astrologer->profileImage, ['http://','https://']) ? @$order->astrologer->profileImage : '/' . @$order->astrologer->profileImage); ?>"
                             onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                             alt="Customer image"
                             onclick="openImage('<?php echo e(Str::startsWith( @$order->astrologer->profileImage, ['http://','https://']) ? @$order->astrologer->profileImage : '/' . @$order->astrologer->profileImage); ?>')" />
                                                <?php else: ?>
                                                 <img class="rounded-full" src="/build/assets/images/person.png"
                                                    onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                                                    alt="image" />

                                                <?php endif; ?>
                                            </div>
                                        </div>
                                </td>
                                <td class="text-center"><?php echo e($order->address_number); ?></td>
                                <td class="text-center"><?php echo e($order->address_flatno); ?>,<?php echo e($order->address_locality); ?>,<?php echo e($order->address_landmark); ?>,<?php echo e($order->address_city); ?>,<?php echo e($order->address_state); ?>,<?php echo e($order->address_country); ?>,<?php echo e($order->address_pincode); ?></td>
                                <td class="text-center"><?php echo e($order->puja_name); ?></td>
                                <td class="text-center">
                                    <div class="flex items-center">
                                            <div class="image-fit zoom-in" style="height:2.3rem;width:2.3rem;">
                                    <?php if(!empty($order->pujas) && !empty($order->pujas->puja_images)): ?>
                                        <?php
                                            $images = is_array($order->pujas->puja_images) ? $order->pujas->puja_images : explode(',', $order->pujas->puja_images);
                                        ?>

                                            <?php $__currentLoopData = $images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <img class="rounded-full cursor-pointer"
                                                src="<?php echo e(Str::startsWith( $image, ['http://','https://']) ? $image : '/' . $image); ?>"
                                                onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                                                alt="Customer image"
                                                onclick="openImage('<?php echo e(Str::startsWith( $image, ['http://','https://']) ? $image : '/' . $image); ?>')" />
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php else: ?>
                                        <img class="rounded-full" src="/build/assets/images/person.png"
                                                    onerror="this.onerror=null;this.src='/build/assets/images/person.png';"
                                                    alt="image" />
                                    <?php endif; ?>
                                    </div>
                                        </div>
                                </td>
                                <td class="text-center"><?php echo e($order->package_name); ?></td>
                                <td class="text-center"><?php echo e($currency->value); ?> <?php echo e(number_format($order->order_total_price,2)); ?></td>
                                <td class="text-center">
                                    <?php echo e(date('d-m-Y', strtotime($order->created_at)) ? date('d-m-Y h:i a', strtotime($order->created_at)) : '--'); ?>

                                </td>
                                <td class="text-center"><?php echo e($order->puja_order_status); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <!-- Fullscreen Image Viewer -->
<div class="image-overlay" id="imageOverlay">
                <img src="your-image.jpg" id="popupImage" alt="Full Screen Image">
                <span class="closebtn" id="closeBtn">&times;</span>
            </div>
            <script>
            const overlay = document.getElementById('imageOverlay');
            const closeBtn = document.getElementById('closeBtn');
            function openImage(src) {
                document.getElementById('popupImage').src = src;
                overlay.classList.add('active');
            }
            closeBtn.addEventListener('click', () => {
                overlay.classList.remove('active');
            });
            overlay.addEventListener('click', (e) => {
                if(e.target === overlay) {
                    overlay.classList.remove('active');
                }
            });
            </script>

        <!-- END: Data List -->
        <!-- BEGIN: Pagination -->
        <?php if($totalRecords > 0): ?>
            <div class="d-inline text-slate-500 pagecount">Showing <?php echo e($start); ?> to <?php echo e($end); ?> of
                <?php echo e($totalRecords); ?> entries</div>
        <?php endif; ?>
        <div class="d-inline intro-y col-span-12 addbtn ">
            <nav class="w-full sm:w-auto sm:mr-auto">
                <ul class="pagination" id="pagination">
                    <li class="page-item <?php echo e($page == 1 ? 'disabled' : ''); ?>">
                        <a class="page-link" href="<?php echo e(route('puja-order-list', ['page' => $page - 1])); ?>">
                            <i class="w-4 h-4" data-lucide="chevron-left"></i>
                        </a>
                    </li>
                    <?php for($i = 0; $i < $totalPages; $i++): ?>
                        <li class="page-item <?php echo e($page == $i + 1 ? 'active' : ''); ?> ">
                            <a class="page-link"
                                href="<?php echo e(route('puja-order-list', ['page' => $i + 1])); ?>"><?php echo e($i + 1); ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo e($page == $totalPages ? 'disabled' : ''); ?>">
                        <a class="page-link" href="<?php echo e(route('puja-order-list', ['page' => $page + 1])); ?>">
                            <i class="w-4 h-4" data-lucide="chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    <?php else: ?>
        <div class="intro-y" style="height:100%">
            <div style="display:flex;align-items:center;height:100%;">
                <div style="margin:auto">
                    <img src="/build/assets/images/nodata.png" style="height:290px" alt="noData">
                    <h3 class="text-center">No Data Available</h3>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('script'); ?>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"  ></script>
<script>
        $(document).ready(function() {
            jQuery('.select2').select2();
        });


    jQuery.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function() {

        jQuery(document).on('change','.assignPuja',function(){
            const astrologerId = $(this).val();
            const pujaOrderId = $(this).data('id');

            if (astrologerId) {
                jQuery.ajax({
                    url: '<?php echo e(route('puja-order.update')); ?>',
                    type: 'POST',
                    data: {
                        astrologer_id: astrologerId,
                        puja_order_id: pujaOrderId,
                    },
                    success: function(response) {

                        console.log(response);
                        if (response.success) { // Assuming your response has a success field
                            toastr.success('Astrologer assigned successfully!', 'Success', {
                                "closeButton": true,
                                "progressBar": true
                            });
                        } else {
                            printErrorMsg(response.error);
                        }
                    },
                    error: function(xhr) {
                        toastr.error('Failed to assign astrologer. Please try again.', 'Error', {
                            "closeButton": true,
                            "progressBar": true
                        });
                        console.error('Update failed:', xhr);
                    }
                });
            }
        });
    });

    function printErrorMsg(msg) {
        // Display error messages
        jQuery.each(msg, function(key, value) {
            toastr.error(value, 'Validation Error', {
                "closeButton": true,
                "progressBar": true
            });
        });
    }

</script>
    <script>
        $(window).on('load', function() {
            $('.loader').hide();
        });
        document.getElementById('clearButton').addEventListener('click', function () {
        const form = document.getElementById('filterForm');
        form.reset(); // Reset the form fields to their default values
        window.location.href = "<?php echo e(route('puja-order-list')); ?>"; // Redirect to remove query parameters
    });
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('../layout/' . $layout, \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/tdcatalog/public_html/astrology/resources/views/pages/puja-order.blade.php ENDPATH**/ ?>