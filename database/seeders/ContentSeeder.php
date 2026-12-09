<?php

namespace Database\Seeders;

use App\Models\Campaign;
use App\Models\Category;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Slider;
use Illuminate\Database\Seeder;

/**
 * Initial Madad content: categories, campaigns, services and slider.
 *
 * Campaign goals are estimates built from unit costs published by
 * humanitarian organisations (see the notes in data/campaigns.php).
 * Images are freely licensed photos from Wikimedia Commons; their
 * attribution is listed in config/photo_credits.php.
 *
 * Safe to run more than once: records are matched by their English title.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [];
        foreach ($this->data('categories') as $key => $title) {
            $categories[$key] = Category::firstOrCreate(['title->en' => $title['en']], ['title' => $title]);
        }

        foreach ($this->data('campaigns') as $data) {
            $campaign = Campaign::firstOrNew(['title->en' => $data['title']['en']]);
            $campaign->fill([
                'title' => $data['title'],
                'content' => $data['content'],
                'goal' => $data['goal'],
                'unit_cost' => $data['unit_cost'],
                'unit_label' => $data['unit_label'],
                'status' => 'active',
                'category_id' => $categories[$data['category']]->id,
            ])->save();

            $campaign->image()->updateOrCreate([], ['path' => $data['image']]);

            foreach ($data['gallery'] ?? [] as $path) {
                $campaign->gallery()->firstOrCreate(['path' => $path, 'type' => 'gallery']);
            }
        }

        foreach ($this->data('services') as $data) {
            Service::firstOrNew(['title->en' => $data['title']['en']])->fill($data)->save();
        }

        // Keep an image the admin already uploaded.
        Setting::firstOrCreate(['key' => 'about_image'], ['value' => 'uploads/settings/madad-about.webp']);

        foreach ($this->data('sliders') as $data) {
            $image = $data['image'];
            unset($data['image']);
            $slider = Slider::firstOrNew(['title->en' => $data['title']['en']]);
            $slider->fill($data)->save();
            $slider->image()->updateOrCreate([], ['path' => $image]);
        }
    }

    /** Content lives in database/seeders/data/{name}.php, one file per kind. */
    private function data(string $name): array
    {
        return require __DIR__ . '/data/' . $name . '.php';
    }
}
