
<x-app-layout>

    <div class="min-h-screen bg-slate-100 py-12">

        <div class="max-w-7xl mx-auto px-6">

            <!-- Welcome Section -->
            <div class="bg-gradient-to-r from-slate-900 to-slate-700 rounded-2xl p-10 text-white shadow-xl mb-10">

                <p class="text-amber-400 font-semibold tracking-widest text-sm">
                    RESTAURANT MANAGEMENT SYSTEM
                </p>

                <h1 class="text-4xl font-bold mt-4">
                    Welcome Back, {{ Auth::user()->name }}!
                </h1>

                <p class="text-slate-300 mt-3">
                    Manage your restaurant menu from one place.
                </p>

                <div class="mt-6">
                    <a href="{{ route('home') }}"
                       class="inline-block bg-amber-400 hover:bg-amber-500 text-slate-900 font-bold px-6 py-3 rounded-lg transition">
                        View Public Menu →
                    </a>
                </div>

            </div>


            <!-- Management Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                <!-- Categories Card -->
                <div class="bg-white rounded-2xl p-8 shadow-md hover:shadow-xl transition border border-slate-200">

                    <div class="w-16 h-16 bg-blue-100 rounded-xl flex items-center justify-center text-3xl">
                        📂
                    </div>

                    <h2 class="text-2xl font-bold text-slate-800 mt-6">
                        Manage Categories
                    </h2>

                    <p class="text-slate-500 mt-3 leading-relaxed">
                        Add new food categories, organize your menu
                        and delete existing categories.
                    </p>

                    <a href="{{ route('admin.categories.index') }}"
                       class="inline-block mt-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                        Go to Categories →
                    </a>

                </div>


                <!-- Meals Card -->
                <div class="bg-white rounded-2xl p-8 shadow-md hover:shadow-xl transition border border-slate-200">

                    <div class="w-16 h-16 bg-green-100 rounded-xl flex items-center justify-center text-3xl">
                        🍔
                    </div>

                    <h2 class="text-2xl font-bold text-slate-800 mt-6">
                        Manage Meals
                    </h2>

                    <p class="text-slate-500 mt-3 leading-relaxed">
                        Add restaurant meals, assign categories,
                        manage prices and delete meals.
                    </p>

                    <a href="{{ route('admin.meals.index') }}"
                       class="inline-block mt-6 bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                        Go to Meals →
                    </a>

                </div>

            </div>


            <!-- Footer -->
            <div class="text-center mt-12 text-slate-400 text-sm">
                Restaurant Management System © {{ date('Y') }}
            </div>

        </div>

    </div>

</x-app-layout>
