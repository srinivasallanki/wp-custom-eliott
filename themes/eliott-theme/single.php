<?php get_header(); ?>

<main class="container mx-auto px-4 py-12">
        <div class="w-3/4 mx-auto">

        <!-- Back to blog -->
         <p class="mb-6"><a href="<?php echo site_url('/blog');?>" class="text-slate-400 text-md hover:text-orange-500">&#8592 Back to blog</a></p>
     
        <?php 
        while(have_posts()){
          the_post();?>
                <!-- Meta -->
                <div class="mb-3 flex items-center space-x-4"><span class="bg-orange-50 border border-orange-200 px-3 py-1 text-orange-600 rounded-full text-sm"><?php echo get_the_category_list(', ')?></span> <span class="text-slate-500 text-sm"><?php the_time('M.d.Y');?></span></div>

                <!-- title -->
                 <h3 class="text-5xl font-semibold mb-5"><?php the_title();?></h3>

                  <!-- This displays the excerpt -->
                <div class="text-slate-400 italic">
                    <?php the_excerpt(); ?>
                </div>

                 <!-- This displays the Image -->
                    <?php if ( has_post_thumbnail() ) {
                        the_post_thumbnail( 'large', array( 'class' => 'rounded-2xl mt-6' ) );
                    } ?>
                  
                <!-- content -->
                 <div class="text-xl/8 text-slate-600 pt-6">
                 <?php the_content();?>
                </div>
<?php }     ?>
                <!-- Previous & Next Navigation -->
                   <div class="my-6 px-6 py-3">
                <div class="flex justify-between items-center">
                    <div class="w-1/2">
                          <?php previous_post_link( '%link', '
                    <p class=" text-slate-500">Previous</p> <span class="text-sm font-semibold hover:text-orange-500">&laquo  %title</span>
                     '  ); ?>
                    </div>
                    <div class="w-1/2 text-right">
                               <?php next_post_link( '%link', '
                    <p class="text-right text-slate-500 ">Next</p> <span class="text-sm font-semibold hover:text-orange-500">%title &raquo</span>
                    '  ); ?>
                    </div>
                </div>
             </div>
             </div>

           
           
</main>

<?php get_footer(); ?>