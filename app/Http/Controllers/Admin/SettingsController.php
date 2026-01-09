<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'social_facebook' => config('app.social_facebook'),
            'social_instagram' => config('app.social_instagram'),
            'social_twitter' => config('app.social_twitter'),
            'map_link' => config('app.map_link'),
        ];
        
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'social_facebook' => 'nullable|url',
            'social_instagram' => 'nullable|url',
            'social_twitter' => 'nullable|url',
            'map_link' => 'nullable|url',
        ]);

        // Update .env file
        $this->updateEnvironmentFile('SOCIAL_FACEBOOK', $request->social_facebook);
        $this->updateEnvironmentFile('SOCIAL_INSTAGRAM', $request->social_instagram);
        $this->updateEnvironmentFile('SOCIAL_TWITTER', $request->social_twitter);
        $this->updateEnvironmentFile('MAP_LINK', $request->map_link);

        return redirect()->route('admin.settings.index')
            ->with('success', 'Ayarlar başarıyla güncellendi!');
    }

    private function updateEnvironmentFile($key, $value)
    {
        $path = base_path('.env');
        
        if (file_exists($path)) {
            $content = file_get_contents($path);
            
            if (strpos($content, $key . '=') !== false) {
                $content = preg_replace(
                    '/^' . $key . '=.*/m',
                    $key . '=' . $value,
                    $content
                );
            } else {
                $content .= "\n" . $key . '=' . $value;
            }
            
            file_put_contents($path, $content);
        }
    }
}
