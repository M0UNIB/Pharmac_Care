
<!DOCTYPE html>
<html>
<head>
    <title>Add Category | PharmaCare</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 550px;
            margin: 40px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            color: #166534;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            box-sizing: border-box;
            margin-bottom: 20px;
        }

        button {
            background: #15803d;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        a {
            display: inline-block;
            margin-left: 12px;
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            color: red;
            margin-top: -15px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add New Category</h1>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <label>Category Name</label>
            <input type="text" name="name"
                   value="{{ old('name') }}"
                   placeholder="Enter category name" required>

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit">Create Category</button>

            <a href="{{ route('categories.index') }}">Cancel</a>
        </form>
    </div>
</body>
</html>
