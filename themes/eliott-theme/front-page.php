<?php get_header(); ?>

<main class="container mx-auto px-4 py-12">
    <div class="min-h-[500px] bg-orange-100 text-4xl font-bold flex items-center justify-center">Hello I'm <span
            class="text-orange-600 pl-4">Eliott</span></div>

    <!-- about -->
    <div id="about" class="min-h-[500px] w-full bg-green-100 text-4xl font-bold flex items-center justify-center my-10">
        A bit about
        who I am</div>

    <!-- Blog -->
    <div id="blog" class="w-full">

        <!-- Titles -->
        <div class="flex justify-between items-end w-full mb-10">
            <div class="">
                <p class="text-orange-600">Thoughts</p>
                <h2 class="text-5xl font-bold">From the blog</h2>
            </div>
            <a href="<?php echo site_url('/blog');?>"
                class="hover:text-orange-600  transition-all ease-in-out delay-100">All articles </a>
        </div>
        <div class="grid grid-cols-4 gap-4">
            <?php
        // 1. Fetch all categories that have posts assigned to them
        $categories = get_categories( array(
            'orderby'    => 'name',
            'order'      => 'ASC',
            'hide_empty' => true, // Skips categories with 0 posts
        ) );

        // Check if we actually have categories
        if ( ! empty( $categories ) ) :
            
            // 2. Loop through each individual category
            foreach ( $categories as $category ) : 

                // 3. Define the arguments for WP_Query
                $args = array(
                    'post_type'      => 'post',
                    'posts_per_page' => 1,                 // Only fetch the 1st (latest) post
                    'cat'            => $category->term_id, // Restrict to the current loop category
                    'post_status'    => 'publish',          // Only show published posts
                );

                // 4. Initialize the custom query
                $category_query = new WP_Query( $args );

                // 5. Check if a post exists and start the standard loop
                if ( $category_query->have_posts() ) : ?>


            <?php while ( $category_query->have_posts() ) : $category_query->the_post(); ?>
            <div
                class="bg-white border border-slate-400 hover:border-orange-600 hover:cursor-pointer rounded-xl relative">
                <!-- Display Featured Image -->
                <?php if ( has_post_thumbnail() ) : ?>
                <div class="post-thumbnail">
                    <a href="<?php the_permalink(); ?>">
                        <?php  the_post_thumbnail( 'medium', array( 'class' => 'rounded-t-xl' ) ); ?>
                    </a>
                </div>
                <?php endif; ?>
                <div class="p-10 pt-5">
                    <div class="mb-3 flex items-center space-x-4"><span
                            class="bg-orange-50 border border-orange-200 px-3 py-1 text-orange-600 rounded-full text-sm"><?php echo get_the_category_list(', ')?></span>
                        <span class="text-slate-500 text-sm"><?php the_time('M.d.Y');?></span>
                    </div>

                    <!-- Display Post Title -->
                    <h3 class="text-xl font-semibold">
                        <a class="hover:text-orange-600" href="<?php the_permalink(); ?>">
                            <?php the_title(); ?>
                        </a>
                    </h3>

                    <!-- Display Post Excerpt -->
                    <div class="pt-6 pb-4 text-slate-500 text-sm"> <?php the_excerpt(); ?></div>
                    <div class="absolute bottom-6 left-10"><a href="<?php the_permalink(); ?>"
                            class="pt-6 hover:text-orange-500">Read more
                            →</a></div>
                </div>
            </div>
            <?php endwhile; ?>

            <?php 
                endif; // End check for category posts

                // 6. VERY IMPORTANT: Reset post data after each custom query loop
                wp_reset_postdata(); 

            endforeach; // End category foreach loop

        else : ?>

            <p><?php esc_html_e( 'No categories found.', 'your-theme-textdomain' ); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Contact -->
    <div id="contact"
        class="min-h-[500px] bg-black flex items-center justify-center my-10 text-slate-400 p-10 rounded-2xl">
        <div class="w-full flex justify-between space-x-5">
            <!-- Left -->
            <div class="w-1/2">
                <p class="text-orange-600">Get in touch</p>
                <h2 class="text-5xl text-white font-bold">Let's work together</h2>

                <p class="py-5">I'm open to UI/UX and frontend missions, short or long-term. Landing page, full product
                    redesign, or just a second pair of eyes — let's talk.</p>
                <ul class="space-y-4">
                    <li><a href="#" class="hover:text-white">hello@eliott.dev</a></li>
                    <li><a href="#" class="hover:text-white">linkedin.com/in/eliott-dev</a></li>
                    <li><a href="#" class="hover:text-white">github.com/eliott-dev</a></li>
                </ul>
            </div>
            <!-- Right -->
            <div class="w-1/2">
                <div class="flex justify-between space-x-5 mb-4">
                    <div class="w-1/2 flex flex-col">
                        <label class="mb-1">Name*</label>
                        <input class="border border-gray-700 bg-gray-900 rounded-lg p-3" type="text" />
                    </div>
                    <div class="w-1/2 flex flex-col">
                        <label class="mb-1">Email*</label>
                        <input class="border border-gray-700 bg-gray-900 rounded-lg p-3" type="email" />
                    </div>
                </div>
                <div class="flex flex-col w-full mb-4">
                    <label class="mb-1">Subject</label>
                    <input class="border border-gray-700 bg-gray-900 rounded-lg p-3" type="text" />
                </div>
                <div class="flex flex-col w-full">
                    <label class="mb-1">Message*</label>
                    <textarea rows="6" class="border border-gray-700 bg-gray-900 rounded-lg p-3"></textarea>
                </div>
                <div class="flex flex-col w-full mt-4">
                    <input
                        class="bg-orange-400 text-white py-3 rounded-2xl font-semibold hover:bg-orange-600 cursor-pointer"
                        type="submit" value="Send Message" />
                </div>


            </div>
        </div>
    </div>
</main>

<?php 
get_footer(); 
?>