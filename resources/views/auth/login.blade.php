@vite(['resources/css/app.css','resources/js/app.js'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans min-h-screen flex items-center justify-center py-6 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full bg-white shadow-lg rounded-lg p-8">
        <div class="text-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="120" height="120" class="inline-block" viewBox="0 0 53 53">
                <path fill="#e7eced" d="m18.613 41.552-7.907 4.313a7.106 7.106 0 0 0-1.269.903A26.377 26.377 0 0 0 26.5 53c6.454 0 12.367-2.31 16.964-6.144a7.015 7.015 0 0 0-1.394-.934l-8.467-4.233a3.229 3.229 0 0 1-1.785-2.888v-3.322c.238-.271.51-.619.801-1.03a19.482 19.482 0 0 0 2.632-5.304c1.086-.335 1.886-1.338 1.886-2.53v-3.546c0-.78-.347-1.477-.886-1.965v-5.126s1.053-7.977-9.75-7.977-9.75 7.977-9.75 7.977v5.126a2.644 2.644 0 0 0-.886 1.965v3.546c0 .934.491 1.756 1.226 2.231.886 3.857 3.206 6.633 3.206 6.633v3.24a3.232 3.232 0 0 1-1.684 2.833z" />
                <path fill="#1E2772" d="M26.953.004C12.32-.246.254 11.414.004 26.047-.138 34.344 3.56 41.801 9.448 46.76a7.041 7.041 0 0 1 1.257-.894l7.907-4.313a3.23 3.23 0 0 0 1.683-2.835v-3.24s-2.321-2.776-3.206-6.633a2.66 2.66 0 0 1-1.226-2.231v-3.546c0-.78.347-1.477.886-1.965v-5.126S15.696 8 26.499 8s9.75 7.977 9.75 7.977v5.126c.54.488.886 1.185.886 1.965v3.546c0 1.192-.8 2.195-1.886 2.53a19.482 19.482 0 0 1-2.632 5.304c-.291.411-.563.759-.801 1.03V38.8c0 1.223.691 2.342 1.785 2.888l8.467 4.233a7.05 7.05 0 0 1 1.39.932c5.71-4.762 9.399-11.882 9.536-19.9C53.246 12.32 41.587.254 26.953.004z" />
            </svg>
        </div>

        <form action="{{ route('login') }}" class="mt-8 space-y-6" method="POST" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="email" class="sr-only">Email address</label>
                <div class="relative">
                    <input id="email" name="email" type="email" required class="w-full px-4 py-3 text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition duration-200" placeholder="Enter email" aria-describedby="email-error" />
                    <svg xmlns="http://www.w3.org/2000/svg" fill="#6b7280" stroke="#6b7280" class="w-5 h-5 absolute right-3 top-1/2 transform -translate-y-1/2" viewBox="0 0 24 24">
                        <circle cx="10" cy="7" r="6"></circle>
                        <path d="M14 15H6a5 5 0 0 0-5 5 3 3 0 0 0 3 3h12a3 3 0 0 0 3-3 5 5 0 0 0-5-5zm8-4h-2.59l.3-.29a1 1 0 0 0-1.42-1.42l-2 2a1 1 0 0 0 0 1.42l2 2a1 1 0 0 0 1.42 0 1 1 0 0 0 0-1.42l-.3-.29H22a1 1 0 0 0 0-2z"></path>
                    </svg>
                </div>
                <p id="email-error" class="hidden mt-1 text-sm text-red-600">Please enter a valid email address.</p>
            </div>

            <div>
                <label for="password" class="sr-only">Password</label>
                <div class="relative">
                    <input id="password" name="password" type="password" required class="w-full px-4 py-3 text-sm text-gray-900 bg-gray-50 border border-gray-300 rounded-md focus:ring-2 focus:ring-indigo-600 focus:border-indigo-600 transition duration-200" placeholder="Enter password" aria-describedby="password-error" />
                    <svg id="password-toggle" xmlns="http://www.w3.org/2000/svg" fill="#6b7280" stroke="#6b7280" class="w-5 h-5 absolute right-3 top-1/2 transform -translate-y-1/2 cursor-pointer hover:opacity-70 transition duration-200" viewBox="0 0 24 24">
                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"></path>
                    </svg>
                </div>
                <p id="password-error" class="hidden mt-1 text-sm text-red-600">Password must be at least 6 characters.</p>
            </div>

            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center">
                    <input id="remember-me" name="remember-me" type="checkbox" class="h-4 w-4 text-indigo-600 focus:ring-indigo-600 border-gray-300 rounded" />
                    <label for="remember-me" class="ml-2 block text-sm text-gray-900">Remember me</label>
                </div>
                <div>
                    <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 hover:underline transition duration-200">Forgot Password?</a>
                </div>
            </div>

            <div>
                <button type="submit" class="w-full py-3 px-4 text-base font-semibold text-white bg-indigo-600 hover:bg-indigo-700 rounded-md shadow focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 transition duration-200">Log in</button>
                <p class="mt-4 text-center text-sm text-gray-600">Don't have an account? <a href="register" class="font-medium text-indigo-600 hover:text-indigo-800 hover:underline transition duration-200">Register here</a></p>
            </div>
        </form>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('password-toggle');
        const emailInput = document.getElementById('email');
        const emailError = document.getElementById('email-error');
        const passwordError = document.getElementById('password-error');

        toggleIcon.addEventListener('click', () => {
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            toggleIcon.innerHTML = isPassword
                ? `<path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>`
                : `<path d="M11.83 9L15 12.16V12c0-1.66-1.34-3-3-3h-.17zM9 12c0 1.66 1.34 3 3 3h.17l-3.17-3.16V12zM1.27 3.27a.996.996 0 0 0 0 1.41l3.86 3.86C3.52 9.86 2.38 11.59 1 12c1.73 4.39 6 7.5 11 7.5 1.63 0 3.14-.36 4.56-.97l3.86 3.86a.996.996 0 1 0 1.41-1.41L2.69 3.27a.996.996 0 0 0-1.42 0z"/>`;
        });

        emailInput.addEventListener('input', () => {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(emailInput.value)) {
                emailError.classList.remove('hidden');
                emailInput.classList.add('border-red-600');
            } else {
                emailError.classList.add('hidden');
                emailInput.classList.remove('border-red-600');
            }
        });

        passwordInput.addEventListener('input', () => {
            if (passwordInput.value.length < 8) {
                passwordError.classList.remove('hidden');
                passwordInput.classList.add('border-red-600');
            } else {
                passwordError.classList.add('hidden');
                passwordInput.classList.remove('border-red-600');
            }
        });
    </script>
</body>
</html>
