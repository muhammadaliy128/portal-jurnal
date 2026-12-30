<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Issue;
use App\Models\Journal;
use App\Models\News;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_page_displays_seeded_content(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Institut Nusantara')
            ->assertSee('Sambutan Rektor')
            ->assertSee('Rekayasa Perangkat Lunak')
            ->assertSee('Lab Otomasi & Robotika')
            ->assertSee('Katalog Jurnal')
            ->assertSee('Edisi Terbaru')
            ->assertSee('Jurnal Teknologi Terapan Nusantara');
    }

    public function test_journals_catalog_and_search(): void
    {
        $this->get(route('journals.index'))
            ->assertOk()
            ->assertSee('Katalog Jurnal')
            ->assertSee('Jurnal Teknologi Terapan Nusantara')
            ->assertSee('Jurnal Rekayasa Informatika & Komputasi')
            ->assertSee('Jurnal Akuntansi & Manajemen Vokasi');

        $this->get(route('journals.index', ['q' => '2746-2280']))
            ->assertOk()
            ->assertSee('Jurnal Rekayasa Informatika & Komputasi')
            ->assertDontSee('Jurnal Akuntansi & Manajemen Vokasi');
    }

    public function test_journal_detail_and_issue_list(): void
    {
        $journal = Journal::query()
            ->where('slug', 'jurnal-teknologi-terapan-nusantara')
            ->with('issues')
            ->firstOrFail();

        $response = $this->get(route('journals.show', $journal->slug))
            ->assertOk()
            ->assertSee($journal->name)
            ->assertSee($journal->issn);

        foreach ($journal->issues as $issue) {
            $response->assertSee($issue->title);
        }

        $this->get(route('journals.show', 'jurnal-tidak-ada'))
            ->assertNotFound();
    }

    public function test_issue_detail_page_and_mismatched_journal_returns_404(): void
    {
        $journal = Journal::query()
            ->where('slug', 'jurnal-teknologi-terapan-nusantara')
            ->firstOrFail();

        $otherJournal = Journal::query()
            ->where('slug', 'jurnal-akuntansi-manajemen-vokasi')
            ->firstOrFail();

        $issue = Issue::query()->where('journal_id', $journal->id)->firstOrFail();
        $otherIssue = Issue::query()->where('journal_id', $otherJournal->id)->firstOrFail();

        $this->get(route('journals.issues.show', [$journal->slug, $issue]))
            ->assertOk()
            ->assertSee($issue->title)
            ->assertSee($journal->name)
            ->assertSee($issue->file_url);

        $this->get(route('journals.issues.show', [$journal->slug, $otherIssue]))
            ->assertNotFound();
    }

    public function test_news_and_announcement_pages(): void
    {
        $article = News::query()->firstOrFail();
        $announcement = Announcement::query()->firstOrFail();

        $this->get(route('news.index'))
            ->assertOk()
            ->assertSee($article->title);

        $this->get(route('news.show', $article->slug))
            ->assertOk()
            ->assertSee($article->title);

        $this->get(route('announcements.index'))
            ->assertOk()
            ->assertSee($announcement->title);

        $this->get(route('announcements.show', $announcement->slug))
            ->assertOk()
            ->assertSee($announcement->title);
    }
}
