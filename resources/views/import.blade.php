<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import Excel</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-orange-50 min-h-screen flex items-center justify-center p-5">

    <div class="bg-white shadow-2xl rounded-[30px] p-10 w-full max-w-xl">

        <h1 class="text-4xl font-black text-orange-500 mb-3">
            Import Data Santri
        </h1>

        <p class="text-slate-500 mb-8">
            Upload file excel data kelulusan siswa.
        </p>

        @if(session('success'))

            <div class="bg-green-100 border border-green-300 text-green-600 p-4 rounded-2xl mb-5">
                {{ session('success') }}
            </div>

        @endif

        <form action="{{ route('import.santri') }}"
              method="POST"
              enctype="multipart/form-data"
              class="space-y-6">

            @csrf

            <input type="file"
                   name="file"
                   class="w-full border border-orange-200 p-4 rounded-2xl">

            <button type="submit"
                    class="w-full bg-orange-500 hover:bg-orange-400 text-white font-bold p-4 rounded-2xl">

                Import Excel

            </button>

        </form>

    </div>

</body>
</html>
