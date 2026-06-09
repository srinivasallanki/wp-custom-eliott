<?php get_header(); ?>

<main class="container mx-auto px-4 py-12">
    <div class="flex justify-center flex-wrap gap-4">

        <?php 
        while(have_posts()){
          the_post();?>

        <div class=" w-[24%] bg-white border border-slate-400 hover:border-orange-600 hover:cursor-pointer rounded-xl">
            <!-- Thumbline -->
            <?php if ( has_post_thumbnail() ) {
                        the_post_thumbnail( 'medium', array( 'class' => 'rounded-tl-xl' ) );
                    } ?>
            <!-- Meta -->
            <div class="p-10">
                <div class="mb-3 flex items-center space-x-4"><span
                        class="bg-orange-50 border border-orange-200 px-3 py-1 text-orange-600 rounded-full text-sm">
                        <?php echo get_the_category_list(', ');?></span> <span
                        class="text-slate-500 text-sm"><?php the_time('M.d.Y');?></span></div>
                <h3 class="text-xl font-semibold"><a href="<?php the_permalink(); ?>"
                        class="hover:text-orange-600"><?php the_title();?></a></h3>

                <!-- except -->
                <div class="pt-2 pb-4 text-slate-500 text-sm"><?php the_excerpt(); ?></div>
                <!-- post link -->
                <a href="<?php the_permalink();?>">Read more →</a>
            </div>
        </div>

        <?php }
       
      ?>
    </div>

    <?php  echo paginate_links();?>
</main>

<?php get_footer(); ?>