<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Restaurant Menu</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
    <!-- Optional: Tailwind or Bootstrap CDN if you want quick styling -->
</head>
<body>
    <div class="container">
        <header>
            <h1>Sarıhan Restaurant</h1>
            <p>Scan the QR code and enjoy our menu!</p>
        </header>

        <nav class="categories">
            @foreach($categories as $category)
                <a href="#category-{{ $category->id }}">{{ $category->name }}</a>
            @endforeach
        </nav>

        @foreach($categories as $category)
            <section id="category-{{ $category->id }}">
                <h2>{{ $category->name }}</h2>
                <div class="menu-items">
                    @foreach($category->items as $item)
                        <div class="menu-item">
                            <img src="{{ $item->image_path ? asset('storage/' . $item->image_path) : asset('images/placeholder.png') }}" alt="{{ $item->name }}" />
                            <div class="item-info">
                                <h3>{{ $item->name }}</h3>
                                <p>{{ $item->description }}</p>
                                <p class="price">{{ number_format($item->price, 2) }} ₺</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
</body>
</html>
