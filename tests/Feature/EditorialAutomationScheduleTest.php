<?php

namespace Tests\Feature;

use Illuminate\Console\Scheduling\Event;
use Illuminate\Console\Scheduling\Schedule;
use Tests\TestCase;

class EditorialAutomationScheduleTest extends TestCase
{
    public function test_news_import_is_scheduled_for_0001_in_istanbul_without_daily_recipe_generation(): void
    {
        $events = collect(app(Schedule::class)->events());
        $event = $events->first(fn (Event $event): bool => str_contains((string) $event->command, 'automation:midnight'));

        $this->assertNotNull($event);
        $this->assertSame('1 0 * * *', $event->expression);
        $this->assertSame('Europe/Istanbul', $event->timezone);
        $this->assertTrue($event->withoutOverlapping);
        $this->assertTrue($event->runInBackground);
        $this->assertFalse($events->contains(fn (Event $event): bool => str_contains((string) $event->command, 'app:generate-daily-menu')));
    }

    public function test_search_console_sitemaps_are_submitted_daily_at_0015_in_istanbul(): void
    {
        $event = collect(app(Schedule::class)->events())
            ->first(fn (Event $event): bool => str_contains((string) $event->command, 'app:submit-search-console-sitemaps'));

        $this->assertNotNull($event);
        $this->assertSame('15 0 * * *', $event->expression);
        $this->assertSame('Europe/Istanbul', $event->timezone);
        $this->assertTrue($event->withoutOverlapping);
        $this->assertTrue($event->runInBackground);
    }
}
