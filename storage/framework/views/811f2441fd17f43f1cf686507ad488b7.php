<div class="bc-list-tour <?php echo e($style_list); ?>">
    <!--[if BLOCK]><![endif]--><?php if($style_list == 'normal'): ?>
        <?php echo $__env->make("Tour::frontend.blocks.list-tour.style-normal", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
    <!--[if BLOCK]><![endif]--><?php if($style_list == "carousel"): ?>
        <?php echo $__env->make("Tour::frontend.blocks.list-tour.style-carousel", array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?><!--[if ENDBLOCK]><![endif]-->
</div>
<?php /**PATH E:\Booking system\GoTrip.2.0.0\Trip-bookint\bc-cms\themes/GoTrip/Tour/Views/frontend/blocks/list-tour/index.blade.php ENDPATH**/ ?>