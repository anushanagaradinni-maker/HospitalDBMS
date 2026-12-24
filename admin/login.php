<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login - Hospital Management System</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

    <div class="bg-white w-full max-w-md p-8 rounded-2xl shadow-lg">

        <!-- Header -->
        <div class="text-center mb-6">

            <div class="text-5xl mb-3">
                🏥
            </div>

            <h1 class="text-2xl font-bold text-blue-700">
                Administrator Login
            </h1>

            <p class="text-gray-500 mt-2">
                Hospital Management System
            </p>

        </div>


        <!-- Login Form -->
        <form action="login_process.php" method="POST">

            <!-- Username -->
            <div class="mb-4">

                <label
                    for="username"
                    class="block text-gray-700 font-semibold mb-2">
                    Username
                </label>

                <input
                    type="text"
                    id="username"
                    name="username"
                    required
                    autocomplete="username"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3
                           focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter username">

            </div>


            <!-- Password -->
            <div class="mb-6">

                <label
                    for="password"
                    class="block text-gray-700 font-semibold mb-2">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    autocomplete="current-password"
                    class="w-full border border-gray-300 rounded-lg px-4 py-3
                           focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter password">

            </div>


            <!-- Login Button -->
            <button
                type="submit"
                id="loginButton"
                class="w-full bg-blue-600 text-white py-3 rounded-lg
                       hover:bg-blue-700 active:bg-blue-800
                       transition font-semibold cursor-pointer">

                Login

            </button>

        </form>


        <!-- Back to Website -->
        <div class="text-center mt-6">

            <a
                href="../index.php"
                class="text-blue-600 hover:text-blue-800 text-sm">

                ← Back to Hospital Website

            </a>

        </div>

    </div>

</body>

</html>