<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        body {
            margin: 0;
            font-family: sans-serif;
            background-color: #f3f4f6;
            height: 100vh;
            display: flex;
        }

        aside {
            width: 16rem; /* 64 */
            background-color: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 1.5rem;
            display: none;
        }

        @media (min-width: 768px) {
            aside {
                display: block;
            }
        }

        aside h2 {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 2rem;
        }

        nav a {
            display: block;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            text-decoration: none;
            color: black;
            margin-bottom: 0.5rem;
        }

        nav a:hover {
            background-color: #e5e7eb; /* gray-200 */
        }

        nav a.text-red-600 {
            color: #dc2626;
        }

        nav a.text-red-600:hover {
            background-color: #fee2e2; /* red-100 */
        }

        main {
            flex: 1;
            padding: 1.5rem;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .welcome h1 {
            font-size: 1.875rem;
            font-weight: 600;
        }

        .welcome p {
            color: #4b5563; /* gray-600 */
        }

        .user-info {
            background-color: #3b82f6; /* blue-500 */
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
        }

        section {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        @media (min-width: 768px) {
            section {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        .card {
            background-color: white;
            padding: 1.5rem;
            border-radius: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }

        .card h2 {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .card p {
            font-size: 1.875rem;
            font-weight: bold;
            margin-top: 0.5rem;
        }
    </style>
</head>
<body>


    <aside>
        <h2>Dashboard</h2>
        <nav>
            <a href="{{route('category.add')}}">Insert Category</a>
            <a href="{{route('category.view')}}">View Category</a>
            <a href="{{route('product.add')}}">Insert Product</a>
            <a href="{{route('product.view')}}">View Product</a>
            <a href="{{route('logout')}}" class="text-red-600">Logout</a>
        </nav>
    </aside>

    <main>

        <header>
            <div class="welcome">
                <h1>Welcome Back </h1>
                <p>Here's what's happening today</p>
            </div>
            <div class="user-info">
                Logged in as: <strong>User</strong>
            </div>
        </header>


        <section>
            <div class="card">
                <h2>Total Categories</h2>
                <p>12</p>
            </div>
            <div class="card">
                <h2>Total Items</h2>
                <p>7</p>
            </div>
            <div class="card">
                <h2>Recent Items</h2>
                <p>5</p>
            </div>
        </section>
    </main>

</body>
</html>
