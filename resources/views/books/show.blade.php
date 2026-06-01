<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Book</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="container mx-auto mt-10">

    <div class="bg-white shadow-lg rounded-lg p-6">

        <h1 class="text-2xl font-bold mb-6">
            Detail Buku
        </h1>

        <table class="table-auto w-full">

            <tr>
                <td class="font-bold">Judul</td>
                <td>{{ $book->title }}</td>
            </tr>

            <tr>
                <td class="font-bold">Penulis</td>
                <td>{{ $book->author }}</td>
            </tr>

            <tr>
                <td class="font-bold">Tahun</td>
                <td>{{ $book->year }}</td>
            </tr>

            <tr>
                <td class="font-bold">Penerbit</td>
                <td>{{ $book->publisher }}</td>
            </tr>

            <tr>
                <td class="font-bold">Kota</td>
                <td>{{ $book->city }}</td>
            </tr>

            <tr>
                <td class="font-bold">Rak Buku</td>
                <td>{{ $book->bookshelf->name }}</td>
            </tr>

            <tr>
                <td class="font-bold">Cover</td>
                <td>
                    <img
                        src="{{ asset('storage/cover_buku/'.$book->cover) }}"
                        width="200">
                </td>
            </tr>

        </table>

        <div class="mt-5">
            <a href="{{ route('book.index') }}"
               class="bg-gray-500 text-white px-4 py-2 rounded">
                Kembali
            </a>
        </div>

    </div>

</div>

</body>
</html>