<?php

use App\Models\AboutSection;
use App\Support\PublicApiCache;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Adds an "AI" skill group and a short paragraph about working with AI to the about section.
 */
return new class extends Migration
{
    private const CATEGORY = ['key' => 'ai', 'label' => 'هوش مصنوعی', 'label_en' => 'AI', 'is_active' => true];

    /** [title, title_en, description, description_en, icon] */
    private const SKILLS = [
        ['Claude Code', 'Claude Code', 'توسعه و رفع باگ با عامل هوش مصنوعی.', 'Building and debugging with an AI agent.', 'mdi:ai-agent'],
        ['مدیریت زمینه', 'Context management', 'مستند کردن قواعد و زمینه‌ی پروژه برای عامل.', 'Documenting project rules and context for the agent.', 'mdi:ai-context'],
        ['AI در محصول', 'AI in products', 'افزودن دستیار هوش مصنوعی به محصول.', 'Adding an AI assistant to a product.', 'mdi:ai-product'],
    ];

    private const ABOUT = [
        'paragraph_two' => 'هوش مصنوعی بخشی از کار روزمره‌ی من است. با Claude Code روی محصولات واقعی کار می‌کنم: زمینه و قوانین هر پروژه مستند است، کامیت و دیپلوی فقط با تأیید من انجام می‌شود و خروجی را خودم در عمل امتحان می‌کنم.',
        'paragraph_two_en' => 'AI is part of my daily work. I use Claude Code on real products: each project\'s context and rules are documented, nothing is committed or deployed without my approval, and I test the result myself.',
    ];

    public function up(): void
    {
        // Tests seed their own content.
        if (app()->runningUnitTests()) {
            return;
        }

        DB::transaction(function (): void {
            $about = DB::table('about_sections')->where('is_active', true)->latest('id')->first();

            if ($about !== null) {
                $this->updateAbout($about);
            }

            $next = (int) DB::table('skills')->max('sort_order');

            foreach (self::SKILLS as [$title, $titleEn, $description, $descriptionEn, $icon]) {
                if (DB::table('skills')->where('category', self::CATEGORY['key'])->where('title', $title)->exists()) {
                    continue;
                }

                DB::table('skills')->insert([
                    'title' => $title,
                    'title_en' => $titleEn,
                    'description' => $description,
                    'description_en' => $descriptionEn,
                    'category' => self::CATEGORY['key'],
                    'icon' => $icon,
                    'sort_order' => ++$next,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        });

        PublicApiCache::flush();
    }

    public function down(): void
    {
        // The about text is ordinary content now; only the added skills are removed.
        DB::table('skills')->where('category', self::CATEGORY['key'])->delete();
        PublicApiCache::flush();
    }

    private function updateAbout(object $about): void
    {
        $categories = AboutSection::normalizedSkillCategories(json_decode((string) $about->skill_categories, true));

        if (! in_array(self::CATEGORY['key'], array_column($categories, 'key'), true)) {
            $categories[] = self::CATEGORY;
        }

        $changes = ['skill_categories' => json_encode($categories, JSON_UNESCAPED_UNICODE)];

        foreach (self::ABOUT as $column => $text) {
            $current = trim((string) $about->{$column});

            if (! str_contains($current, $text)) {
                $changes[$column] = trim("{$current}\n\n{$text}");
            }
        }

        DB::table('about_sections')->where('id', $about->id)->update($changes + ['updated_at' => now()]);
    }
};
