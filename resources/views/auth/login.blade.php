<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mine Store</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .fade {
            opacity: 0;
            transform: scale(0.95);
            transition: all 0.8s ease;
        }
        .fade.show {
            opacity: 1;
            transform: scale(1);
        }
    </style>
</head>

<body class="bg-pink-300 overflow-hidden">

<!-- SLIDE -->
<div id="slide1" class="h-screen flex flex-col items-center justify-center text-center fade show">
    <img src="https://i.pinimg.com/736x/43/d7/27/43d7272f26f6b229282c0c21db2e6b8b.jpg"
         class="w-40 mb-6">
    <h1 class="text-white text-2xl font-bold">
        Welcome to Mine Store
    </h1>
</div>

<!-- LOGIN -->
<div id="loginPage" class="h-screen flex items-center justify-center fade">

    <div class="w-[900px] h-[500px] bg-white rounded-2xl shadow-xl flex overflow-hidden">

        <!-- LEFT -->
        <div class="w-1/2 bg-gradient-to-br from-pink-400 to-pink-300 flex flex-col items-center justify-center text-center">
            <img src="https://i.pinimg.com/736x/43/d7/27/43d7272f26f6b229282c0c21db2e6b8b.jpg"
                class="w-48 mb-6 drop-shadow-lg">
            <p class="text-white text-sm">
                Welcome to Mine Store
            </p>
        </div>

        <!-- RIGHT LOGIN -->
        <div class="w-1/2 flex flex-col items-center justify-center px-10">

            <h2 class="text-3xl font-bold text-pink-500 mb-2">
                Mine Store
            </h2>

            <p class="text-gray-500 mb-6">Login</p>

            <!-- ERROR -->
            @if($errors->has('login'))
                <div class="bg-red-100 border border-red-300 text-red-600 p-3 rounded mb-4 text-sm w-full flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                    </svg>
                    {{ $errors->first('login') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="w-full">
                @csrf

                <!-- USERNAME -->
                <input type="text" name="login" placeholder="Username"
                    autocomplete="username"
                    value="{{ old('login') }}"
                    class="w-full mb-4 p-3 border rounded-lg"
                    required>

                <!-- PASSWORD + ICON -->
                <div class="relative w-full mb-4">
                    <input 
                        type="password" 
                        id="password"
                        name="password" 
                        placeholder="Password"
                        autocomplete="current-password"
                        class="w-full p-3 border rounded-lg pr-10"
                        required
                    >

                    <button type="button" onclick="togglePassword()" 
                        class="absolute right-3 top-3 text-gray-500">

                        <!-- Mata buka -->
                        <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" 
                            class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-width="2" 
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-width="2" 
                                d="M2.458 12C3.732 7.943 7.523 5 12 5
                                c4.477 0 8.268 2.943 9.542 7
                                -1.274 4.057-5.065 7-9.542 7
                                -4.477 0-8.268-2.943-9.542-7z" />
                        </svg>

                        <!-- Mata tutup -->
                        <svg id="eyeClose" xmlns="http://www.w3.org/2000/svg" 
                            class="h-5 w-5 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-width="2"
                                d="M13.875 18.825A10.05 10.05 0 0112 19
                                c-4.478 0-8.27-2.943-9.543-7
                                a9.956 9.956 0 012.042-3.362M6.223 6.223
                                A9.956 9.956 0 0112 5c4.478 0 8.27 2.943
                                9.543 7a9.97 9.97 0 01-4.043 5.058M15 12
                                a3 3 0 11-6 0 3 3 0 016 0zm6 6L3 3"/>
                        </svg>

                    </button>
                </div>

                <!-- BUTTON -->
                <button class="w-full bg-pink-500 text-white p-3 rounded-lg hover:scale-105 transition">
                    Login
                </button>

            </form>

        </div>

    </div>

</div>

<script>
function goToLogin(){
    const slide1 = document.getElementById('slide1');
    const login = document.getElementById('loginPage');

    slide1.classList.remove('show');

    setTimeout(() => {
        slide1.style.display = 'none';
        login.classList.add('show');
    }, 500);
}

@if($errors->any())
    document.getElementById('slide1').style.display = 'none';
    document.getElementById('loginPage').classList.add('show');
@else
    setTimeout(goToLogin, 5000);
@endif

function togglePassword() {
    const password = document.getElementById("password");
    const eyeOpen = document.getElementById("eyeOpen");
    const eyeClose = document.getElementById("eyeClose");

    if (password.type === "password") {
        password.type = "text";
        eyeOpen.classList.add("hidden");
        eyeClose.classList.remove("hidden");
    } else {
        password.type = "password";
        eyeOpen.classList.remove("hidden");
        eyeClose.classList.add("hidden");
    }
}
</script>

</body>
</html>