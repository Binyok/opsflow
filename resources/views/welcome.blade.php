<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OpsFlow - Modern Project Management Platform</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-text {
            background: linear-gradient(135deg, #6366f1 0%, #a855f7 50%, #ec4899 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-glow {
            background: radial-gradient(ellipse at 50% 0%, rgba(99,102,241,0.15) 0%, transparent 70%);
        }
        .float-animation { animation: float 6s ease-in-out infinite; }
        .float-animation-delay { animation: float 6s ease-in-out 2s infinite; }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .card-hover { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-8px); box-shadow: 0 25px 50px -12px rgba(0,0,0,0.15); }
    </style>
</head>
<body class="bg-white text-gray-900 antialiased">

    <!-- Navbar -->
    <nav class="fixed w-full bg-white/80 backdrop-blur-xl z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 bg-indigo-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <span class="font-bold text-xl tracking-tight">OpsFlow</span>
                </div>

                <div class="hidden md:flex items-center gap-8">
                    <a href="#features" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">Features</a>
                    <a href="#how-it-works" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">How it Works</a>
                    <a href="#pricing" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition">Pricing</a>
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-sm font-medium text-gray-700 hover:text-indigo-600 transition">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-5 py-2.5 border border-transparent rounded-lg text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm shadow-indigo-200 transition-all hover:shadow-md hover:shadow-indigo-200">
                                Get Started Free
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative pt-32 pb-20 lg:pt-44 lg:pb-32 overflow-hidden hero-glow">
        <div class="absolute top-20 left-1/4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 float-animation"></div>
        <div class="absolute top-40 right-1/4 w-72 h-72 bg-indigo-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 float-animation-delay"></div>
        <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-96 h-96 bg-pink-200 rounded-full mix-blend-multiply filter blur-3xl opacity-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="inline-flex items-center gap-2 bg-indigo-50 border border-indigo-100 rounded-full px-4 py-1.5 mb-8">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-sm font-medium text-indigo-700">Now in Public Beta</span>
            </div>

            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight leading-[1.1] mb-6">
                Manage projects<br/>
                <span class="gradient-text">like never before.</span>
            </h1>

            <p class="mt-4 text-lg md:text-xl text-gray-500 max-w-2xl mx-auto mb-10 leading-relaxed">
                OpsFlow combines Kanban boards, real-time analytics, and team collaboration into one beautiful platform. Built for teams who ship fast.
            </p>

            <div class="flex flex-col sm:flex-row justify-center gap-4 mb-16">
                @if (Route::has('register'))
                <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-semibold rounded-xl text-white bg-gray-900 hover:bg-black shadow-xl shadow-gray-900/10 hover:shadow-2xl hover:-translate-y-0.5 transition-all duration-200">
                    Start for free
                    <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                @endif
                <a href="#features" class="inline-flex items-center justify-center px-8 py-4 text-base font-semibold rounded-xl text-gray-700 bg-white border border-gray-200 hover:border-gray-300 hover:bg-gray-50 transition-all duration-200">
                    See how it works
                </a>
            </div>

            <!-- App Mockup -->
            <div class="relative mx-auto max-w-5xl">
                <div class="absolute -inset-4 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 rounded-2xl opacity-10 blur-2xl"></div>
                <div class="relative rounded-xl shadow-2xl overflow-hidden border border-gray-200 bg-white">
                    <div class="bg-gray-50 border-b border-gray-200 px-4 py-3 flex items-center gap-2">
                        <div class="flex gap-1.5">
                            <div class="w-3 h-3 rounded-full bg-red-400"></div>
                            <div class="w-3 h-3 rounded-full bg-yellow-400"></div>
                            <div class="w-3 h-3 rounded-full bg-green-400"></div>
                        </div>
                        <div class="flex-1 flex justify-center">
                            <div class="bg-gray-200 rounded-md px-4 py-1 text-xs text-gray-500 w-64 text-center">app.opsflow.io/dashboard</div>
                        </div>
                    </div>
                    <!-- Fake Dashboard Preview -->
                    <div class="p-6 bg-gray-50">
                        <div class="grid grid-cols-4 gap-4 mb-6">
                            <div class="bg-white rounded-lg p-4 border border-gray-100">
                                <div class="text-xs text-gray-400 mb-1">Projects</div>
                                <div class="text-2xl font-bold text-gray-900">12</div>
                            </div>
                            <div class="bg-white rounded-lg p-4 border border-gray-100">
                                <div class="text-xs text-gray-400 mb-1">Active Tasks</div>
                                <div class="text-2xl font-bold text-indigo-600">48</div>
                            </div>
                            <div class="bg-white rounded-lg p-4 border border-gray-100">
                                <div class="text-xs text-gray-400 mb-1">Completed</div>
                                <div class="text-2xl font-bold text-green-600">156</div>
                            </div>
                            <div class="bg-white rounded-lg p-4 border border-gray-100">
                                <div class="text-xs text-gray-400 mb-1">Completion</div>
                                <div class="text-2xl font-bold text-purple-600">76%</div>
                            </div>
                        </div>
                        <div class="grid grid-cols-4 gap-3">
                            @foreach(['Backlog', 'To Do', 'In Progress', 'Done'] as $col)
                            <div class="bg-white rounded-lg border border-gray-100 p-3">
                                <div class="text-xs font-semibold text-gray-700 mb-3 flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full {{ $col === 'Done' ? 'bg-green-500' : ($col === 'In Progress' ? 'bg-yellow-500' : ($col === 'To Do' ? 'bg-blue-500' : 'bg-gray-400')) }}"></div>
                                    {{ $col }}
                                </div>
                                @for($i = 0; $i < rand(2,4); $i++)
                                <div class="bg-gray-50 rounded p-2 mb-2 border border-gray-100">
                                    <div class="h-2 bg-gray-200 rounded w-{{ ['full','3/4','2/3','5/6'][array_rand(['full','3/4','2/3','5/6'])] }} mb-2"></div>
                                    <div class="h-2 bg-gray-100 rounded w-1/2"></div>
                                </div>
                                @endfor
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-bold tracking-tight mb-4">Everything you need to <span class="gradient-text">ship faster</span></h2>
                <p class="text-lg text-gray-500 max-w-2xl mx-auto">Powerful features designed for modern teams. No bloat, no complexity.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @php
                $features = [
                    ['icon' => 'M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7', 'title' => 'Kanban Boards', 'desc' => 'Visualize your workflow with drag-and-drop boards. Customize columns to match your process.', 'color' => 'indigo'],
                    ['icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'title' => 'Real-time Analytics', 'desc' => 'Track productivity scores, task velocity, and team performance with beautiful charts.', 'color' => 'purple'],
                    ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'title' => 'Time Tracking', 'desc' => 'Log hours on tasks, set estimates, and never lose track of where time goes.', 'color' => 'blue'],
                    ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'title' => 'Team Collaboration', 'desc' => 'Assign tasks, mention teammates, and keep everyone aligned on priorities.', 'color' => 'pink'],
                    ['icon' => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01', 'title' => 'Custom Themes', 'desc' => 'Dark mode, project colors, and personalized views. Make it yours.', 'color' => 'amber'],
                    ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Enterprise Security', 'desc' => 'Role-based access, encrypted data, and audit logs to keep your team secure.', 'color' => 'green'],
                ];
                @endphp

                @foreach($features as $feature)
                <div class="card-hover bg-white rounded-2xl p-8 border border-gray-100 shadow-sm">
                    <div class="w-12 h-12 bg-{{ $feature['color'] }}-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-{{ $feature['color'] }}-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $feature['icon'] }}"/></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $feature['title'] }}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed">{{ $feature['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-bold tracking-tight mb-4">Get started in <span class="gradient-text">3 simple steps</span></h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @php
                $steps = [
                    ['num' => '01', 'title' => 'Create a Project', 'desc' => 'Set up your project with a name, color, deadline, and team members in seconds.'],
                    ['num' => '02', 'title' => 'Organize with Boards', 'desc' => 'Use Kanban boards to visualize your workflow. Drag tasks between columns effortlessly.'],
                    ['num' => '03', 'title' => 'Track & Deliver', 'desc' => 'Monitor progress with real-time analytics. Hit deadlines and celebrate wins.'],
                ];
                @endphp

                @foreach($steps as $step)
                <div class="text-center">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white text-xl font-bold mb-6 shadow-lg shadow-indigo-200">
                        {{ $step['num'] }}
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $step['title'] }}</h3>
                    <p class="text-gray-500 leading-relaxed">{{ $step['desc'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Pricing -->
    <section id="pricing" class="py-24 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-bold tracking-tight mb-4">Simple, transparent <span class="gradient-text">pricing</span></h2>
                <p class="text-lg text-gray-500">No hidden fees. Cancel anytime.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto">
                @php
                $plans = [
                    ['name' => 'Starter', 'price' => 'Free', 'period' => 'forever', 'features' => ['Up to 3 projects', '10 tasks per board', 'Basic analytics', 'Email support'], 'cta' => 'Get Started', 'featured' => false],
                    ['name' => 'Pro', 'price' => '$12', 'period' => '/month', 'features' => ['Unlimited projects', 'Unlimited tasks', 'Advanced analytics', 'Priority support', 'Team collaboration', 'Custom themes'], 'cta' => 'Start Pro Trial', 'featured' => true],
                    ['name' => 'Enterprise', 'price' => '$49', 'period' => '/month', 'features' => ['Everything in Pro', 'SSO & SAML', 'Audit logs', 'Dedicated support', 'Custom integrations', 'SLA guarantee'], 'cta' => 'Contact Sales', 'featured' => false],
                ];
                @endphp

                @foreach($plans as $plan)
                <div class="relative card-hover rounded-2xl p-8 {{ $plan['featured'] ? 'bg-gray-900 text-white border-2 border-indigo-500 shadow-xl shadow-indigo-900/20 scale-105' : 'bg-white border border-gray-200' }}">
                    @if($plan['featured'])
                    <div class="absolute -top-4 left-1/2 -translate-x-1/2">
                        <span class="bg-indigo-600 text-white text-xs font-bold px-4 py-1.5 rounded-full shadow-lg">Most Popular</span>
                    </div>
                    @endif
                    <h3 class="text-lg font-bold mb-2">{{ $plan['name'] }}</h3>
                    <div class="flex items-baseline mb-6">
                        <span class="text-4xl font-extrabold">{{ $plan['price'] }}</span>
                        <span class="ml-1 text-sm {{ $plan['featured'] ? 'text-gray-400' : 'text-gray-500' }}">{{ $plan['period'] }}</span>
                    </div>
                    <ul class="space-y-3 mb-8">
                        @foreach($plan['features'] as $f)
                        <li class="flex items-center text-sm">
                            <svg class="w-5 h-5 mr-3 {{ $plan['featured'] ? 'text-indigo-400' : 'text-green-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            {{ $f }}
                        </li>
                        @endforeach
                    </ul>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}" class="block w-full text-center py-3 rounded-xl font-semibold text-sm transition-all {{ $plan['featured'] ? 'bg-indigo-600 text-white hover:bg-indigo-500' : 'bg-gray-100 text-gray-900 hover:bg-gray-200' }}">
                        {{ $plan['cta'] }}
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-24 bg-white">
        <div class="max-w-4xl mx-auto px-4 text-center">
            <div class="bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 rounded-3xl p-12 md:p-16 shadow-2xl shadow-indigo-500/20 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2"></div>
                <div class="absolute bottom-0 left-0 w-48 h-48 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2"></div>
                <div class="relative z-10">
                    <h2 class="text-3xl md:text-4xl font-extrabold text-white mb-4">Ready to supercharge your workflow?</h2>
                    <p class="text-indigo-100 text-lg mb-8 max-w-xl mx-auto">Join thousands of teams already using OpsFlow to ship better products, faster.</p>
                    <a href="{{ Route::has('register') ? route('register') : '#' }}" class="inline-flex items-center justify-center px-8 py-4 text-base font-semibold rounded-xl text-indigo-600 bg-white hover:bg-gray-50 shadow-xl transition-all hover:-translate-y-0.5">
                        Get Started Free
                        <svg class="w-5 h-5 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-400 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="flex items-center gap-2 mb-4 md:mb-0">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <span class="font-bold text-white">OpsFlow</span>
                </div>
                <p class="text-sm">&copy; {{ date('Y') }} OpsFlow. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>