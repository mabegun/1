<?php
/**
 * The main template file
 * @package ProKB
 */

if (!defined('ABSPATH')) exit;

get_header();

$is_logged_in = is_user_logged_in();
$current_user_id = get_current_user_id();
$prokb_role = $is_logged_in ? get_user_meta($current_user_id, 'prokb_role', true) : null;
?>

<!-- Страница входа -->
<div id="login-page" class="login-container <?php echo $is_logged_in && $prokb_role ? 'hidden' : ''; ?>">
    <div class="login-box card-static p-8">
        <div class="text-center mb-8">
            <div class="login-logo">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-slate-800">Проектное бюро</h1>
            <p class="text-slate-500 mt-2">Система управления проектами</p>
        </div>
        <form id="login-form" class="space-y-5">
            <div class="form-group mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2" for="login-email">Email</label>
                <input type="email" id="login-email" class="input-field w-full" placeholder="email@prokb.ru" required>
            </div>
            <div class="form-group mb-5">
                <label class="block text-sm font-medium text-slate-700 mb-2" for="login-password">Пароль</label>
                <input type="password" id="login-password" class="input-field w-full" placeholder="••••••••" required>
            </div>
            <p id="login-error" class="error-message hidden mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span>Неверный email или пароль</span>
            </p>
            <button type="submit" class="btn-primary w-full text-center">
                <span id="login-btn-text">Войти</span>
                <span id="login-btn-loader" class="loader hidden"></span>
            </button>
        </form>
        <div class="mt-8 pt-6 border-t border-slate-100">
            <p class="text-xs text-slate-400 text-center mb-3">Демо-доступы (любой пароль от 4 символов):</p>
            <div class="text-xs text-slate-500 text-center space-y-1 bg-slate-50 rounded-xl p-3">
                <p><span class="font-medium">Директор:</span> ivanov@prokb.ru</p>
                <p><span class="font-medium">ГИП:</span> sidorova@prokb.ru</p>
                <p><span class="font-medium">Сотрудник:</span> petrov@prokb.ru</p>
            </div>
        </div>
    </div>
</div>

<!-- Основное приложение -->
<div id="app" class="app-container <?php echo $is_logged_in && $prokb_role ? '' : 'hidden'; ?>">
    <aside class="sidebar" id="sidebar">
        <div class="p-5">
            <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50">
                <div id="user-avatar" class="avatar bg-gradient-to-br from-slate-700 to-slate-500 text-white"></div>
                <div class="flex-1 min-w-0">
                    <p id="user-name" class="font-semibold text-slate-800 truncate"></p>
                    <p id="user-position" class="text-xs text-slate-500"></p>
                </div>
            </div>
        </div>
        <nav class="flex-1 px-3 py-2">
            <div class="mb-2 px-3 text-xs font-medium text-slate-400 uppercase tracking-wider">Меню</div>
            <button data-nav="dashboard" class="sidebar-item active">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                Дашборд
            </button>
            <button data-nav="projects" class="sidebar-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
                Проекты
            </button>
            <button data-nav="tasks" class="sidebar-item">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>
                Задачи
                <span id="tasks-badge" class="ml-auto bg-red-500 text-white text-xs px-2 py-0.5 rounded-full hidden">0</span>
            </button>
            <button id="employees-nav" data-nav="employees" class="sidebar-item hidden">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                Сотрудники
            </button>
            <button id="archive-nav" data-nav="archive" class="sidebar-item hidden">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" /></svg>
                Архив
            </button>
        </nav>
        <div class="p-3 border-t border-slate-100">
            <button id="logout-btn" class="sidebar-item w-full text-left text-slate-500 hover:text-slate-700 hover:bg-slate-50">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                Выйти
            </button>
        </div>
    </aside>

    <main class="main-content">
        <!-- Дашборд -->
        <div id="dashboard-page" class="page active page-content">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-slate-800">Дашборд</h1>
                <p id="welcome-text" class="text-slate-500 mt-1"></p>
            </div>
            <div class="grid grid-cols-4 gap-6 mb-8 stat-cards">
                <div class="stat-card"><p class="text-sm text-slate-500 mb-1">Всего проектов</p><p id="stat-total-projects" class="text-3xl font-bold text-slate-800">0</p></div>
                <div class="stat-card"><p class="text-sm text-slate-500 mb-1">В работе</p><p id="stat-in-progress" class="text-3xl font-bold text-blue-600">0</p></div>
                <div class="stat-card"><p class="text-sm text-slate-500 mb-1">В экспертизе</p><p id="stat-in-expertise" class="text-3xl font-bold text-amber-600">0</p></div>
                <div class="stat-card"><p class="text-sm text-slate-500 mb-1">Выполнено</p><p id="stat-completed-projects" class="text-3xl font-bold text-green-600">0</p></div>
            </div>
            <div class="grid grid-cols-3 gap-6">
                <div class="col-span-2">
                    <div class="card-static p-6">
                        <h2 class="font-semibold text-slate-800 mb-5">Активные проекты</h2>
                        <div id="dashboard-projects" class="space-y-4"></div>
                    </div>
                </div>
                <div>
                    <div class="card-static p-6">
                        <h2 class="font-semibold text-slate-800 mb-5">Мои задачи</h2>
                        <div id="dashboard-tasks" class="space-y-3"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Проекты -->
        <div id="projects-page" class="page page-content">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Проекты</h1>
                    <p class="text-slate-500 mt-1">Управление проектами организации</p>
                </div>
                <button id="new-project-btn" class="btn-primary hidden">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Новый проект
                </button>
            </div>
            <!-- Табы статусов -->
            <div class="flex gap-2 mb-6 project-status-tabs">
                <button class="status-tab active" data-status="in_progress">В работе</button>
                <button class="status-tab" data-status="in_expertise">В экспертизе</button>
                <button class="status-tab" data-status="completed">Выполнено</button>
                <button class="status-tab" data-status="archived">Архив</button>
            </div>
            <div class="flex gap-4 mb-6">
                <input type="text" id="projects-search" placeholder="Поиск по проектам..." class="input-field flex-1">
                <select id="projects-filter-type" class="input-field bg-white" style="max-width: 200px;">
                    <option value="">Все типы</option>
                    <option value="construction">Новое строительство</option>
                    <option value="capital_repair">Капитальный ремонт</option>
                    <option value="reconstruction">Реконструкция</option>
                    <option value="modernization">Модернизация</option>
                </select>
            </div>
            <div id="projects-list" class="grid gap-5"></div>
        </div>

        <!-- Карточка проекта -->
        <div id="project-page" class="page page-content">
            <button id="back-to-projects" class="back-btn mb-6">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                Назад к проектам
            </button>
            <div class="flex items-start justify-between mb-6">
                <div>
                    <h1 id="project-title" class="text-2xl font-bold text-slate-800"></h1>
                    <p id="project-address" class="text-slate-500 mt-1"></p>
                </div>
                <div id="project-actions" class="flex gap-2">
                    <select id="project-status-select" class="input-field bg-white">
                        <option value="in_progress">В работе</option>
                        <option value="in_expertise">В экспертизе</option>
                        <option value="completed">Выполнено</option>
                        <option value="archived">В архив</option>
                    </select>
                    <button id="edit-project-btn" class="btn-secondary hidden">Редактировать</button>
                </div>
            </div>
            
            <!-- Табы проекта -->
            <div class="flex gap-2 mb-6 project-tabs border-b border-slate-200">
                <button class="project-tab active" data-tab="info">Основное</button>
                <button class="project-tab" data-tab="intro">Вводная информация</button>
                <button class="project-tab" data-tab="contacts">Контакты</button>
                <button class="project-tab" data-tab="sections">Разделы</button>
                <button class="project-tab" data-tab="investigations">Изыскания</button>
                <button class="project-tab hidden" data-tab="expertise">Экспертиза</button>
            </div>
            
            <!-- Контент табов -->
            <div id="project-tab-content">
                <!-- Основное -->
                <div id="tab-info" class="project-tab-content">
                    <div id="project-info" class="card-static p-6 mb-6"></div>
                </div>
                
                <!-- Вводная информация -->
                <div id="tab-intro" class="project-tab-content hidden">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-slate-800">Вводные данные</h3>
                        <button id="add-intro-block-btn" class="btn-secondary text-sm hidden">+ Добавить блок</button>
                    </div>
                    <div id="intro-blocks" class="space-y-4"></div>
                </div>
                
                <!-- Контакты -->
                <div id="tab-contacts" class="project-tab-content hidden">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-slate-800">Контактные лица</h3>
                        <button id="add-contact-btn" class="btn-secondary text-sm hidden">+ Добавить контакт</button>
                    </div>
                    <div id="project-contacts" class="grid gap-4"></div>
                </div>
                
                <!-- Разделы -->
                <div id="tab-sections" class="project-tab-content hidden">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-slate-800">Разделы проектирования</h3>
                        <button id="add-section-btn" class="btn-secondary text-sm hidden">+ Добавить раздел</button>
                    </div>
                    <div id="project-sections" class="grid gap-4"></div>
                </div>
                
                <!-- Изыскания -->
                <div id="tab-investigations" class="project-tab-content hidden">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-slate-800">Изыскания</h3>
                        <button id="add-investigation-btn" class="btn-secondary text-sm hidden">+ Добавить изыскание</button>
                    </div>
                    <div id="project-investigations" class="grid gap-4"></div>
                </div>
                
                <!-- Экспертиза -->
                <div id="tab-expertise" class="project-tab-content hidden">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-semibold text-slate-800">Экспертиза</h3>
                        <button id="add-expertise-stage-btn" class="btn-secondary text-sm hidden">+ Добавить этап</button>
                    </div>
                    <div id="positive-conclusion" class="mb-6 hidden">
                        <div class="card-static p-4 bg-green-50 border-green-200">
                            <div class="flex items-center gap-3">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                <div>
                                    <p class="font-medium text-green-800">Положительное заключение</p>
                                    <a id="conclusion-link" href="#" target="_blank" class="text-sm text-green-600 underline">Скачать файл</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div id="project-expertise-stages" class="space-y-4"></div>
                </div>
            </div>
        </div>

        <!-- Раздел проекта -->
        <div id="section-page" class="page page-content">
            <button id="back-to-project" class="back-btn mb-6">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                Назад к проекту
            </button>
            <div class="mb-8">
                <h1 id="section-title" class="text-2xl font-bold text-slate-800"></h1>
                <p id="section-project-name" class="text-slate-500 mt-1"></p>
            </div>
            <div class="grid grid-cols-3 gap-6">
                <div>
                    <div class="card-static p-6">
                        <h3 class="font-semibold text-slate-800 mb-5">Информация о разделе</h3>
                        <div id="section-info"></div>
                    </div>
                </div>
                <div class="col-span-2">
                    <div class="card-static overflow-hidden">
                        <div class="p-6 border-b border-slate-100">
                            <h3 class="font-semibold text-slate-800">Обсуждение раздела</h3>
                        </div>
                        <div id="section-messages" class="p-6 space-y-4 max-h-96 overflow-y-auto"></div>
                        <div class="p-6 border-t border-slate-100 bg-slate-50">
                            <form id="message-form" class="flex gap-3">
                                <textarea id="message-content" class="input-field flex-1 resize-none" rows="2" placeholder="Напишите сообщение..." required></textarea>
                                <div class="flex flex-col gap-2 justify-end">
                                    <label class="flex items-center gap-2 text-sm text-slate-500">
                                        <input type="checkbox" id="message-critical" class="w-4 h-4 rounded"> Критично
                                    </label>
                                    <button type="submit" class="btn-primary text-sm">Отправить</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Сотрудники -->
        <div id="employees-page" class="page page-content">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Сотрудники</h1>
                    <p class="text-slate-500 mt-1">Управление командой</p>
                </div>
                <button id="new-employee-btn" class="btn-primary hidden">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Добавить сотрудника
                </button>
            </div>
            <div class="flex gap-4 mb-6">
                <input type="text" id="employees-search" placeholder="Поиск по сотрудникам..." class="input-field flex-1">
            </div>
            <div id="employees-list" class="grid gap-4"></div>
        </div>

        <!-- Профиль сотрудника -->
        <div id="employee-profile-page" class="page page-content">
            <button id="back-to-employees" class="back-btn mb-6">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                Назад к сотрудникам
            </button>
            <div class="grid grid-cols-3 gap-6">
                <div>
                    <div class="card-static p-6">
                        <div class="text-center mb-4">
                            <div id="profile-avatar" class="avatar avatar-lg mx-auto text-white text-2xl mb-3"></div>
                            <h2 id="profile-name" class="text-xl font-bold text-slate-800"></h2>
                            <p id="profile-position" class="text-slate-500"></p>
                        </div>
                        <div class="border-t border-slate-100 pt-4 space-y-3">
                            <div class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                <span id="profile-email" class="text-sm text-slate-600"></span>
                            </div>
                            <div id="profile-phone-row" class="flex items-center gap-3">
                                <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                                <span id="profile-phone" class="text-sm text-slate-600"></span>
                            </div>
                        </div>
                        <div id="profile-competencies" class="mt-4 pt-4 border-t border-slate-100 hidden">
                            <p class="text-xs text-slate-500 mb-2">Компетенции</p>
                            <div id="profile-competencies-list" class="flex gap-1 flex-wrap"></div>
                        </div>
                    </div>
                </div>
                <div class="col-span-2 space-y-6">
                    <div class="card-static p-6">
                        <h3 class="font-semibold text-slate-800 mb-4">Участие в проектах</h3>
                        <div id="profile-sections" class="space-y-3"></div>
                    </div>
                    <div id="employee-notes-section" class="card-static p-6 hidden">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-semibold text-slate-800">Заметки о сотруднике</h3>
                            <button id="add-employee-note-btn" class="btn-secondary text-sm">+ Добавить заметку</button>
                        </div>
                        <p class="text-xs text-slate-400 mb-3">Видны только директору и ГИПу</p>
                        <div id="employee-notes" class="space-y-3"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Архив -->
        <div id="archive-page" class="page page-content">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-slate-800">Архив</h1>
                <p class="text-slate-500 mt-1">Архивированные проекты и сотрудники</p>
            </div>
            <div class="flex gap-4 mb-6">
                <button class="archive-tab active" data-type="projects">Проекты</button>
                <button class="archive-tab" data-type="employees">Сотрудники</button>
            </div>
            <div id="archive-content"></div>
        </div>

        <!-- Задачи -->
        <div id="tasks-page" class="page page-content">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-2xl font-bold text-slate-800">Задачи</h1>
                    <p class="text-slate-500 mt-1">Управление задачами</p>
                </div>
                <button id="new-task-btn" class="btn-primary">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Новая задача
                </button>
            </div>
            <div class="flex gap-4 mb-6">
                <select id="tasks-filter" class="input-field bg-white" style="max-width: 200px;">
                    <option value="all">Все задачи</option>
                    <option value="my">Мои задачи</option>
                    <option value="created">Я постановщик</option>
                </select>
                <select id="tasks-status-filter" class="input-field bg-white" style="max-width: 200px;">
                    <option value="">Все статусы</option>
                    <option value="not_started">Новые</option>
                    <option value="in_progress">В работе</option>
                    <option value="completed">Выполненные</option>
                </select>
            </div>
            <div id="tasks-list" class="grid gap-4"></div>
        </div>
    </main>
</div>

<div id="overlay" class="overlay"></div>
<button id="mobile-menu-btn" class="mobile-menu-btn">
    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
</button>
<div id="toast-container" class="toast-container"></div>

<!-- Модальное окно нового проекта -->
<div id="new-project-modal" class="modal">
    <div class="modal-content w-full max-w-2xl">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-slate-800">Новый проект</h2>
            <button class="modal-close w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form id="new-project-form" class="p-6 space-y-5">
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Название проекта *</label>
                <input type="text" name="name" class="input-field w-full" placeholder="Жилой дом по адресу..." required>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Адрес объекта</label>
                <input type="text" name="address" class="input-field w-full" placeholder="г. Москва, ул. ..., д. ...">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Тип работ</label>
                    <select name="type" class="input-field w-full bg-white">
                        <option value="construction">Новое строительство</option>
                        <option value="capital_repair">Капитальный ремонт</option>
                        <option value="reconstruction">Реконструкция</option>
                        <option value="modernization">Модернизация</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Срок выполнения</label>
                    <input type="date" name="deadline" class="input-field w-full">
                </div>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Экспертиза</label>
                <select name="expertise" class="input-field w-full bg-white">
                    <option value="none">Не требуется</option>
                    <option value="state">Государственная экспертиза</option>
                    <option value="non_state">Негосударственная экспертиза</option>
                </select>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Разделы проекта</label>
                <div id="project-sections-checkboxes" class="grid grid-cols-4 gap-2"></div>
            </div>
        </form>
        <div class="p-6 border-t border-slate-100 flex justify-end gap-3">
            <button type="button" class="btn-secondary modal-close">Отмена</button>
            <button type="submit" form="new-project-form" class="btn-primary">Создать проект</button>
        </div>
    </div>
</div>

<!-- Модальное окно редактирования проекта -->
<div id="edit-project-modal" class="modal">
    <div class="modal-content w-full max-w-2xl">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-slate-800">Редактирование проекта</h2>
            <button class="modal-close w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form id="edit-project-form" class="p-6 space-y-5">
            <input type="hidden" name="project_id" id="edit-project-id">
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Название проекта *</label>
                <input type="text" name="name" id="edit-project-name" class="input-field w-full" required>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Адрес объекта</label>
                <input type="text" name="address" id="edit-project-address" class="input-field w-full">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Тип работ</label>
                    <select name="type" id="edit-project-type" class="input-field w-full bg-white">
                        <option value="construction">Новое строительство</option>
                        <option value="capital_repair">Капитальный ремонт</option>
                        <option value="reconstruction">Реконструкция</option>
                        <option value="modernization">Модернизация</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Срок выполнения</label>
                    <input type="date" name="deadline" id="edit-project-deadline" class="input-field w-full">
                </div>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Экспертиза</label>
                <select name="expertise" id="edit-project-expertise" class="input-field w-full bg-white">
                    <option value="none">Не требуется</option>
                    <option value="state">Государственная экспертиза</option>
                    <option value="non_state">Негосударственная экспертиза</option>
                </select>
            </div>
        </form>
        <div class="p-6 border-t border-slate-100 flex justify-between gap-3">
            <button type="button" id="delete-project-btn" class="btn-primary bg-red-600 hover:bg-red-700">Удалить проект</button>
            <div class="flex gap-3">
                <button type="button" class="btn-secondary modal-close">Отмена</button>
                <button type="submit" form="edit-project-form" class="btn-primary">Сохранить</button>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно контакта -->
<div id="contact-modal" class="modal">
    <div class="modal-content w-full max-w-lg">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-slate-800">Контактное лицо</h2>
            <button class="modal-close w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form id="contact-form" class="p-6 space-y-5">
            <input type="hidden" name="contact_id" id="contact-id">
            <input type="hidden" name="project_id" id="contact-project-id">
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">ФИО *</label>
                <input type="text" name="name" id="contact-name" class="input-field w-full" required>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Роль</label>
                <input type="text" name="role" id="contact-role" class="input-field w-full" placeholder="Заказчик, Подрядчик...">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Телефон</label>
                    <input type="tel" name="phone" id="contact-phone" class="input-field w-full">
                </div>
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                    <input type="email" name="email" id="contact-email" class="input-field w-full">
                </div>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Заметки</label>
                <textarea name="notes" id="contact-notes" class="input-field w-full" rows="2"></textarea>
            </div>
        </form>
        <div class="p-6 border-t border-slate-100 flex justify-between gap-3">
            <button type="button" id="delete-contact-btn" class="btn-primary bg-red-600 hover:bg-red-700 hidden">Удалить</button>
            <div class="flex gap-3 ml-auto">
                <button type="button" class="btn-secondary modal-close">Отмена</button>
                <button type="submit" form="contact-form" class="btn-primary">Сохранить</button>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно изыскания -->
<div id="investigation-modal" class="modal">
    <div class="modal-content w-full max-w-2xl">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-slate-800">Изыскание</h2>
            <button class="modal-close w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form id="investigation-form" class="p-6 space-y-5">
            <input type="hidden" name="investigation_id" id="investigation-id">
            <input type="hidden" name="project_id" id="investigation-project-id">
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Тип изыскания *</label>
                <select name="type" id="investigation-type" class="input-field w-full bg-white" required>
                    <option value="">Выберите тип...</option>
                </select>
            </div>
            <div id="custom-investigation-name" class="form-group hidden">
                <label class="block text-sm font-medium text-slate-700 mb-2">Название изыскания</label>
                <input type="text" name="custom_name" id="investigation-custom-name" class="input-field w-full">
            </div>
            <div class="border-t border-slate-100 pt-5">
                <h4 class="font-medium text-slate-800 mb-4">Подрядчик</h4>
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Название организации</label>
                        <input type="text" name="contractor_name" id="investigation-contractor-name" class="input-field w-full">
                    </div>
                    <div class="form-group">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Контактное лицо</label>
                        <input type="text" name="contractor_contact" id="investigation-contractor-contact" class="input-field w-full">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Телефон</label>
                        <input type="tel" name="contractor_phone" id="investigation-contractor-phone" class="input-field w-full">
                    </div>
                    <div class="form-group">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                        <input type="email" name="contractor_email" id="investigation-contractor-email" class="input-field w-full">
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-4 border-t border-slate-100 pt-5">
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Статус</label>
                    <select name="status" id="investigation-status" class="input-field w-full bg-white">
                        <option value="not_started">Не начато</option>
                        <option value="in_progress">В работе</option>
                        <option value="completed">Завершено</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Дата начала</label>
                    <input type="date" name="start_date" id="investigation-start-date" class="input-field w-full">
                </div>
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Дата окончания</label>
                    <input type="date" name="end_date" id="investigation-end-date" class="input-field w-full">
                </div>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Примечания</label>
                <textarea name="notes" id="investigation-notes" class="input-field w-full" rows="2"></textarea>
            </div>
        </form>
        <div class="p-6 border-t border-slate-100 flex justify-between gap-3">
            <button type="button" id="delete-investigation-btn" class="btn-primary bg-red-600 hover:bg-red-700 hidden">Удалить</button>
            <div class="flex gap-3 ml-auto">
                <button type="button" class="btn-secondary modal-close">Отмена</button>
                <button type="submit" form="investigation-form" class="btn-primary">Сохранить</button>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно этапа экспертизы -->
<div id="expertise-stage-modal" class="modal">
    <div class="modal-content w-full max-w-2xl">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-slate-800">Этап экспертизы</h2>
            <button class="modal-close w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form id="expertise-stage-form" class="p-6 space-y-5">
            <input type="hidden" name="stage_id" id="stage-id">
            <input type="hidden" name="project_id" id="stage-project-id">
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Тип экспертизы *</label>
                <select name="type" id="stage-type" class="input-field w-full bg-white" required>
                    <option value="">Выберите тип...</option>
                </select>
            </div>
            <div class="border-t border-slate-100 pt-5">
                <h4 class="font-medium text-slate-800 mb-4">Экспертная организация</h4>
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Название организации</label>
                    <input type="text" name="expert_org" id="stage-expert-org" class="input-field w-full">
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="form-group">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Контактное лицо</label>
                        <input type="text" name="expert_contact" id="stage-expert-contact" class="input-field w-full">
                    </div>
                    <div class="form-group">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Телефон</label>
                        <input type="tel" name="expert_phone" id="stage-expert-phone" class="input-field w-full">
                    </div>
                    <div class="form-group">
                        <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                        <input type="email" name="expert_email" id="stage-expert-email" class="input-field w-full">
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-4 border-t border-slate-100 pt-5">
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Статус</label>
                    <select name="status" id="stage-status" class="input-field w-full bg-white">
                        <option value="not_submitted">Не отправлено</option>
                        <option value="submitted">Отправлено</option>
                        <option value="in_review">На рассмотрении</option>
                        <option value="remarks">Получены замечания</option>
                        <option value="approved">Принято</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Дата подачи</label>
                    <input type="date" name="submitted_date" id="stage-submitted-date" class="input-field w-full">
                </div>
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Дата заключения</label>
                    <input type="date" name="conclusion_date" id="stage-conclusion-date" class="input-field w-full">
                </div>
            </div>
            <div class="form-group border-t border-slate-100 pt-5">
                <label class="block text-sm font-medium text-slate-700 mb-2">Файл заключения</label>
                <input type="file" name="conclusion_file" id="stage-conclusion-file" class="input-field w-full" accept=".pdf,.doc,.docx">
            </div>
        </form>
        <div class="p-6 border-t border-slate-100 flex justify-between gap-3">
            <button type="button" id="delete-stage-btn" class="btn-primary bg-red-600 hover:bg-red-700 hidden">Удалить</button>
            <div class="flex gap-3 ml-auto">
                <button type="button" class="btn-secondary modal-close">Отмена</button>
                <button type="submit" form="expertise-stage-form" class="btn-primary">Сохранить</button>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно замечания -->
<div id="remark-modal" class="modal">
    <div class="modal-content w-full max-w-lg">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-slate-800">Замечание экспертизы</h2>
            <button class="modal-close w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form id="remark-form" class="p-6 space-y-5">
            <input type="hidden" name="stage_id" id="remark-stage-id">
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Раздел</label>
                <select name="section_code" id="remark-section-code" class="input-field w-full bg-white">
                    <option value="">Общее замечание</option>
                </select>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Текст замечания *</label>
                <textarea name="content" id="remark-content" class="input-field w-full" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Прикрепить файлы</label>
                <input type="file" name="files" id="remark-files" class="input-field w-full" multiple>
            </div>
        </form>
        <div class="p-6 border-t border-slate-100 flex justify-end gap-3">
            <button type="button" class="btn-secondary modal-close">Отмена</button>
            <button type="submit" form="remark-form" class="btn-primary">Добавить</button>
        </div>
    </div>
</div>

<!-- Модальное окно вводного блока -->
<div id="intro-block-modal" class="modal">
    <div class="modal-content w-full max-w-lg">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-slate-800">Вводный блок</h2>
            <button class="modal-close w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form id="intro-block-form" class="p-6 space-y-5">
            <input type="hidden" name="block_id" id="intro-block-id">
            <input type="hidden" name="project_id" id="intro-block-project-id">
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Название *</label>
                <input type="text" name="title" id="intro-block-title" class="input-field w-full" required>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Тип</label>
                <select name="type" id="intro-block-type" class="input-field w-full bg-white">
                    <option value="text">Текст</option>
                    <option value="files">Файлы</option>
                </select>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Содержание</label>
                <textarea name="content" id="intro-block-content" class="input-field w-full" rows="4"></textarea>
            </div>
        </form>
        <div class="p-6 border-t border-slate-100 flex justify-between gap-3">
            <button type="button" id="delete-intro-block-btn" class="btn-primary bg-red-600 hover:bg-red-700 hidden">Удалить</button>
            <div class="flex gap-3 ml-auto">
                <button type="button" class="btn-secondary modal-close">Отмена</button>
                <button type="submit" form="intro-block-form" class="btn-primary">Сохранить</button>
            </div>
        </div>
    </div>
</div>

<!-- Модальное окно сотрудника -->
<div id="new-employee-modal" class="modal">
    <div class="modal-content w-full max-w-lg">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-slate-800">Новый сотрудник</h2>
            <button class="modal-close w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form id="new-employee-form" class="p-6 space-y-5">
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">ФИО *</label>
                <input type="text" name="name" class="input-field w-full" required>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Email *</label>
                <input type="email" name="email" class="input-field w-full" required>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Телефон</label>
                <input type="tel" name="phone" class="input-field w-full">
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Должность</label>
                <input type="text" name="position" class="input-field w-full">
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Роль</label>
                <select name="role" class="input-field w-full bg-white">
                    <option value="employee">Сотрудник</option>
                    <option value="gip">ГИП</option>
                    <option value="director">Директор</option>
                </select>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Компетенции</label>
                <div id="employee-competencies" class="grid grid-cols-3 gap-2"></div>
            </div>
        </form>
        <div class="p-6 border-t border-slate-100 flex justify-end gap-3">
            <button type="button" class="btn-secondary modal-close">Отмена</button>
            <button type="submit" form="new-employee-form" class="btn-primary">Добавить</button>
        </div>
    </div>
</div>

<!-- Модальное окно заметки о сотруднике -->
<div id="employee-note-modal" class="modal">
    <div class="modal-content w-full max-w-lg">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-slate-800">Заметка о сотруднике</h2>
            <button class="modal-close w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form id="employee-note-form" class="p-6 space-y-5">
            <input type="hidden" name="employee_id" id="note-employee-id">
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Текст заметки *</label>
                <textarea name="content" id="note-content" class="input-field w-full" rows="4" required></textarea>
            </div>
        </form>
        <div class="p-6 border-t border-slate-100 flex justify-end gap-3">
            <button type="button" class="btn-secondary modal-close">Отмена</button>
            <button type="submit" form="employee-note-form" class="btn-primary">Сохранить</button>
        </div>
    </div>
</div>

<!-- Модальное окно задачи -->
<div id="new-task-modal" class="modal">
    <div class="modal-content w-full max-w-lg">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-slate-800">Новая задача</h2>
            <button class="modal-close w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form id="new-task-form" class="p-6 space-y-5">
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Название задачи *</label>
                <input type="text" name="title" class="input-field w-full" required>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Описание</label>
                <textarea name="description" class="input-field w-full" rows="3"></textarea>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Проект</label>
                <select name="project_id" class="input-field w-full bg-white" id="task-project-select">
                    <option value="">Без проекта</option>
                </select>
            </div>
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Исполнитель</label>
                <select name="assignee_id" class="input-field w-full bg-white" id="task-assignee-select">
                    <option value="">Выберите исполнителя</option>
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Срок</label>
                    <input type="date" name="deadline" class="input-field w-full">
                </div>
                <div class="form-group">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Приоритет</label>
                    <select name="priority" class="input-field w-full bg-white">
                        <option value="low">Низкий</option>
                        <option value="medium" selected>Средний</option>
                        <option value="high">Высокий</option>
                        <option value="critical">Критичный</option>
                    </select>
                </div>
            </div>
        </form>
        <div class="p-6 border-t border-slate-100 flex justify-end gap-3">
            <button type="button" class="btn-secondary modal-close">Отмена</button>
            <button type="submit" form="new-task-form" class="btn-primary">Создать задачу</button>
        </div>
    </div>
</div>

<!-- Модальное окно добавления раздела -->
<div id="add-section-modal" class="modal">
    <div class="modal-content w-full max-w-md">
        <div class="p-6 border-b border-slate-100 flex justify-between items-center">
            <h2 class="text-xl font-bold text-slate-800">Добавить раздел</h2>
            <button class="modal-close w-8 h-8 rounded-lg hover:bg-slate-100 flex items-center justify-center text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <form id="add-section-form" class="p-6 space-y-5">
            <input type="hidden" name="project_id" id="add-section-project-id">
            <div class="form-group">
                <label class="block text-sm font-medium text-slate-700 mb-2">Раздел</label>
                <select name="section_code" id="add-section-code" class="input-field w-full bg-white" required>
                    <option value="">Выберите раздел...</option>
                </select>
            </div>
        </form>
        <div class="p-6 border-t border-slate-100 flex justify-end gap-3">
            <button type="button" class="btn-secondary modal-close">Отмена</button>
            <button type="submit" form="add-section-form" class="btn-primary">Добавить</button>
        </div>
    </div>
</div>

<?php get_footer(); ?>
