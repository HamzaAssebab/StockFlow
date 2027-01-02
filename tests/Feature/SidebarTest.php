<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SidebarTest extends TestCase
{
    use RefreshDatabase;

    public static function pages(): array
    {
        return [
            'suppliers' => ['suppliers.index', 'suppliers.index', 'ordersSuppliersSubmenu'],
            'deleted suppliers' => ['suppliers.trashed', 'suppliers.index', 'ordersSuppliersSubmenu'],
            'purchasing' => ['purchasing.dashboard', 'purchasing.dashboard', 'ordersSuppliersSubmenu'],
            'orders' => ['orders.index', 'orders.index', 'ordersSuppliersSubmenu'],
            'orders history' => ['orders.history', 'orders.history', 'ordersSuppliersSubmenu'],
            'users' => ['users.index', 'users.index', 'usersSubmenu'],
            'deleted users' => ['users.trashed', 'users.index', 'usersSubmenu'],
            'new user' => ['users.create', 'users.create', 'usersSubmenu'],
            'home' => ['home', null, null],
        ];
    }

    #[DataProvider('pages')]
    public function test_current_link_is_active_and_its_dropdown_is_open(string $page, ?string $activeLink, ?string $openMenu): void
    {
        $this->withoutVite();

        $this->assertSidebar(route($page), $activeLink, $openMenu);
    }

    public function test_user_details_page_keeps_the_users_list_active(): void
    {
        $this->withoutVite();

        $this->assertSidebar(route('users.show', User::factory()->create()), 'users.index', 'usersSubmenu');
    }

    private function assertSidebar(string $url, ?string $activeLink, ?string $openMenu): void
    {
        $html = $this->get($url)->assertOk()->getContent();

        $document = new \DOMDocument();
        @$document->loadHTML($html);
        $xpath = new \DOMXPath($document);

        $active = [];
        foreach ($xpath->query('//aside//a[contains(@class, "active")]') as $link) {
            $active[] = $link->getAttribute('href');
        }

        $open = [];
        foreach ($xpath->query('//aside//div[contains(@class, "collapse show")]') as $menu) {
            $open[] = $menu->getAttribute('id');
        }

        $this->assertSame($activeLink ? [route($activeLink)] : [], $active);
        $this->assertSame($openMenu ? [$openMenu] : [], $open);
    }
}
