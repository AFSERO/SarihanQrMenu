@extends('admin.layout')

@section('content')
<div class="container mx-auto px-6 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Sosyal Medya & Harita Ayarları</h1>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Facebook -->
                <div>
                    <label for="social_facebook" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fab fa-facebook text-blue-600 mr-2"></i>
                        Facebook URL
                    </label>
                    <input type="url" 
                           name="social_facebook" 
                           id="social_facebook" 
                           value="{{ $settings['social_facebook'] }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="https://facebook.com/restaurant">
                    @error('social_facebook')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Instagram -->
                <div>
                    <label for="social_instagram" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fab fa-instagram text-pink-600 mr-2"></i>
                        Instagram URL
                    </label>
                    <input type="url" 
                           name="social_instagram" 
                           id="social_instagram" 
                           value="{{ $settings['social_instagram'] }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="https://instagram.com/restaurant">
                    @error('social_instagram')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Twitter -->
                <div>
                    <label for="social_twitter" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fab fa-twitter text-blue-400 mr-2"></i>
                        Twitter URL
                    </label>
                    <input type="url" 
                           name="social_twitter" 
                           id="social_twitter" 
                           value="{{ $settings['social_twitter'] }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="https://twitter.com/restaurant">
                    @error('social_twitter')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Map Link -->
                <div>
                    <label for="map_link" class="block text-sm font-medium text-gray-700 mb-2">
                        <i class="fas fa-map-marker-alt text-red-600 mr-2"></i>
                        Google Maps URL
                    </label>
                    <input type="url" 
                           name="map_link" 
                           id="map_link" 
                           value="{{ $settings['map_link'] }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="https://maps.google.com/...">
                    @error('map_link')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" 
                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition-colors">
                    <i class="fas fa-save mr-2"></i>
                    Ayarları Kaydet
                </button>
            </div>
        </form>

        <div class="mt-8 p-4 bg-gray-50 rounded-lg">
            <h3 class="text-lg font-semibold text-gray-800 mb-3">
                <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                Bilgi
            </h3>
            <ul class="text-sm text-gray-600 space-y-2">
                <li>• Sosyal medya linklerini boş bırakırsanız, ilgili butonlar menüde görünmeyecektir.</li>
                <li>• Harita linki için Google Maps'ten restoranınızın konumunu paylaşın.</li>
                <li>• Tüm linkler yeni sekmede açılacaktır.</li>
                <li>• Ayarlar kaydedildikten sonra menü sayfasında hemen görünecektir.</li>
            </ul>
        </div>
    </div>
</div>
@endsection
