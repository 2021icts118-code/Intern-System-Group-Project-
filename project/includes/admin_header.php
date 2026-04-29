<?php
?>
<header class="glass-nav px-8 py-4 flex justify-between items-center sticky top-0 z-10 no-print">
    <div>
        <h2 class="text-xl font-bold text-gray-800 tracking-tight">
            <?php echo isset($page_title) ? $page_title : 'InternSystem'; ?>
        </h2>
        <p class="text-[10px] text-gd-green-600 font-bold uppercase tracking-widest mt-0.5">
            <?php echo isset($page_subtitle) ? $page_subtitle : 'Administrative Hub'; ?>
        </p>
    </div>

</header>