<?php

namespace IDCGames\UI\View\Components;

use Illuminate\View\Component;
use Illuminate\Support\Facades\Auth;

class Navbar extends Component
{
    public array $services;
    public string $currentService;
    public ?object $user;
    public bool $isLauncher;

    public function __construct(string $active = '')
    {
        $this->services = array_filter(
            config('idcgames-ui.services', []),
            static fn (string $key): bool => $key === $active || ! in_array($key, ['forum', 'gifts'], true),
            ARRAY_FILTER_USE_KEY,
        );
        $this->currentService = $active;
        $this->user           = Auth::user();
        $this->isLauncher     = static::detectLauncher();
    }

    public function render()
    {
        // En el launcher se oculta la barra — la lógica SSO sigue intacta
        if ($this->isLauncher) {
            return '';
        }
        return view('idcgames::components.navbar');
    }

    public static function detectLauncher(): bool
    {
        $ua = request()->userAgent() ?? '';
        return stripos($ua, 'idclauncher') !== false;
    }
}
