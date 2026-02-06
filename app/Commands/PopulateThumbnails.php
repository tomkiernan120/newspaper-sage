<?php

namespace App\Commands;

use Illuminate\Console\Command;
use WP_Query;

class PopulateThumbnails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'thumbnails:populate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Populate featured images for posts that are missing them.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $query = new WP_Query([
            'post_type' => 'post',
            'posts_per_page' => -1,
            'meta_query' => [
                [
                    'key' => '_thumbnail_id',
                    'compare' => 'NOT EXISTS',
                ],
            ],
        ]);

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $post_id = get_the_ID();
                $category = get_the_category($post_id)[0] ?? null;

                if ($category) {
                    $this->set_featured_image($post_id, $category->name);
                    $this->info("Set featured image for post ID {$post_id} in category '{$category->name}'");
                } else {
                    $this->warn("Post ID {$post_id} has no category, skipping.");
                }
            }
        } else {
            $this->info('No posts found without featured images.');
        }

        wp_reset_postdata();

        return 0;
    }

    private function set_featured_image($post_id, $category_name)
    {
        // This is a placeholder function. You would implement logic here to fetch or generate an image based on the category name.
        // For example, you could use a service like Unsplash to get a relevant image and then set it as the featured image for the post.

        // Example pseudo-code:
        // $image_url = $this->fetch_image_for_category($category_name);
        // if ($image_url) {
        //     // Download the image, attach it to WordPress, and set it as the featured image for the post.
        // }
    }
}