/**
 * Проектное Бюро - Frontend Application
 * 
 * @package ProKB
 * @version 1.0.0
 */

(function() {
    'use strict';

    // ============================================================================
    // ГЛОБАЛЬНЫЕ ПЕРЕМЕННЫЕ
    // ============================================================================

    const App = {
        // Состояние
        user: null,
        projects: [],
        employees: [],
        tasks: [],
        currentProject: null,
        currentSection: null,

        // Элементы DOM
        elements: {},

        // Метки статусов
        statusLabels: {
            not_started: { label: 'Не начато', class: 'status-not-started' },
            in_progress: { label: 'В работе', class: 'status-in-progress' },
            completed: { label: 'Готово', class: 'status-completed' },
            revision: { label: 'На доработке', class: 'status-revision' }
        },

        // Приоритеты
        priorityLabels: {
            low: { label: 'Низкий', class: 'priority-low' },
            medium: { label: 'Средний', class: 'priority-medium' },
            high: { label: 'Высокий', class: 'priority-high' },
            critical: { label: 'Критичный', class: 'priority-critical' }
        },

        // Типы проектов
        projectTypes: {
            construction: 'Новое строительство',
            capital_repair: 'Капитальный ремонт',
            reconstruction: 'Реконструкция',
            modernization: 'Модернизация',
            demolition: 'Снос'
        }
    };

    // ============================================================================
    // ИНИЦИАЛИЗАЦИЯ
    // ============================================================================

    function init() {
        cacheElements();
        bindEvents();
        checkAuth();
    }

    function cacheElements() {
        App.elements = {
            // Страницы
            loginPage: document.getElementById('login-page'),
            app: document.getElementById('app'),
            pages: document.querySelectorAll('.page'),
            
            // Форма входа
            loginForm: document.getElementById('login-form'),
            loginEmail: document.getElementById('login-email'),
            loginPassword: document.getElementById('login-password'),
            loginError: document.getElementById('login-error'),
            loginBtnText: document.getElementById('login-btn-text'),
            loginBtnLoader: document.getElementById('login-btn-loader'),
            
            // Информация о пользователе
            userAvatar: document.getElementById('user-avatar'),
            userName: document.getElementById('user-name'),
            userPosition: document.getElementById('user-position'),
            welcomeText: document.getElementById('welcome-text'),
            
            // Навигация
            sidebarItems: document.querySelectorAll('.sidebar-item[data-nav]'),
            employeesNav: document.getElementById('employees-nav'),
            newProjectBtn: document.getElementById('new-project-btn'),
            newEmployeeBtn: document.getElementById('new-employee-btn'),
            newTaskBtn: document.getElementById('new-task-btn'),
            logoutBtn: document.getElementById('logout-btn'),
            
            // Статистика
            statTotalProjects: document.getElementById('stat-total-projects'),
            statInProgress: document.getElementById('stat-in-progress'),
            statCompletedSections: document.getElementById('stat-completed-sections'),
            statEmployees: document.getElementById('stat-employees'),
            
            // Контейнеры
            dashboardProjects: document.getElementById('dashboard-projects'),
            dashboardTasks: document.getElementById('dashboard-tasks'),
            projectsList: document.getElementById('projects-list'),
            employeesList: document.getElementById('employees-list'),
            tasksList: document.getElementById('tasks-list'),
            
            // Проект
            projectTitle: document.getElementById('project-title'),
            projectAddress: document.getElementById('project-address'),
            projectInfo: document.getElementById('project-info'),
            projectSections: document.getElementById('project-sections'),
            backToProjects: document.getElementById('back-to-projects'),
            
            // Раздел
            sectionTitle: document.getElementById('section-title'),
            sectionProjectName: document.getElementById('section-project-name'),
            sectionInfo: document.getElementById('section-info'),
            sectionMessages: document.getElementById('section-messages'),
            backToProject: document.getElementById('back-to-project'),
            messageForm: document.getElementById('message-form'),
            messageContent: document.getElementById('message-content'),
            messageCritical: document.getElementById('message-critical'),
            
            // Фильтры
            projectsSearch: document.getElementById('projects-search'),
            projectsFilterType: document.getElementById('projects-filter-type'),
            employeesSearch: document.getElementById('employees-search'),
            tasksFilter: document.getElementById('tasks-filter'),
            tasksStatusFilter: document.getElementById('tasks-status-filter'),
            
            // Модальные окна
            newProjectModal: document.getElementById('new-project-modal'),
            newEmployeeModal: document.getElementById('new-employee-modal'),
            newTaskModal: document.getElementById('new-task-modal'),
            newProjectForm: document.getElementById('new-project-form'),
            newEmployeeForm: document.getElementById('new-employee-form'),
            newTaskForm: document.getElementById('new-task-form'),
            
            // Мобильное меню
            sidebar: document.getElementById('sidebar'),
            overlay: document.getElementById('overlay'),
            mobileMenuBtn: document.getElementById('mobile-menu-btn'),
            
            // Toast
            toastContainer: document.getElementById('toast-container'),
            
            // Tasks badge
            tasksBadge: document.getElementById('tasks-badge')
        };
    }

    function bindEvents() {
        // Форма входа
        App.elements.loginForm.addEventListener('submit', handleLogin);
        
        // Выход
        App.elements.logoutBtn.addEventListener('click', handleLogout);
        
        // Навигация
        App.elements.sidebarItems.forEach(item => {
            item.addEventListener('click', () => showPage(item.dataset.nav));
        });
        
        // Кнопки создания
        App.elements.newProjectBtn.addEventListener('click', () => showModal('new-project-modal'));
        App.elements.newEmployeeBtn.addEventListener('click', () => showModal('new-employee-modal'));
        App.elements.newTaskBtn.addEventListener('click', () => openNewTaskModal());
        
        // Формы создания
        App.elements.newProjectForm.addEventListener('submit', handleCreateProject);
        App.elements.newEmployeeForm.addEventListener('submit', handleCreateEmployee);
        App.elements.newTaskForm.addEventListener('submit', handleCreateTask);
        
        // Сообщения
        App.elements.messageForm.addEventListener('submit', handleSendMessage);
        
        // Навигация назад
        App.elements.backToProjects.addEventListener('click', () => showPage('projects'));
        App.elements.backToProject.addEventListener('click', backToProject);
        
        // Фильтры
        App.elements.projectsSearch.addEventListener('input', debounce(renderProjects, 300));
        App.elements.projectsFilterType.addEventListener('change', renderProjects);
        App.elements.employeesSearch.addEventListener('input', debounce(renderEmployees, 300));
        App.elements.tasksFilter.addEventListener('change', loadTasks);
        App.elements.tasksStatusFilter.addEventListener('change', loadTasks);
        
        // Модальные окна
        document.querySelectorAll('.modal-close').forEach(btn => {
            btn.addEventListener('click', closeModals);
        });
        
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closeModals();
            });
        });
        
        // Мобильное меню
        App.elements.mobileMenuBtn.addEventListener('click', toggleMobileMenu);
        App.elements.overlay.addEventListener('click', closeMobileMenu);
        
        // Клавиша Escape
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closeModals();
                closeMobileMenu();
            }
        });
    }

    // ============================================================================
    // АВТОРИЗАЦИЯ
    // ============================================================================

    function checkAuth() {
        apiRequest('check_auth')
            .then(response => {
                if (response.success && response.data.authenticated) {
                    App.user = response.data.user;
                    showApp();
                } else {
                    showLoginPage();
                }
            })
            .catch(() => showLoginPage());
    }

    function handleLogin(e) {
        e.preventDefault();
        
        const email = App.elements.loginEmail.value.trim();
        const password = App.elements.loginPassword.value;
        
        if (!email || !password) {
            showLoginError('Введите email и пароль');
            return;
        }
        
        setLoading(true);
        hideLoginError();
        
        apiRequest('login', { email, password })
            .then(response => {
                if (response.success) {
                    App.user = response.data.user;
                    showApp();
                    showToast('Добро пожаловать!', 'success');
                } else {
                    showLoginError(response.data.message || 'Ошибка авторизации');
                }
            })
            .catch(() => showLoginError('Ошибка соединения'))
            .finally(() => setLoading(false));
    }

    function handleLogout() {
        apiRequest('logout')
            .then(() => {
                App.user = null;
                showLoginPage();
                showToast('Вы вышли из системы', 'info');
            })
            .catch(() => showToast('Ошибка выхода', 'error'));
    }

    function showLoginPage() {
        App.elements.loginPage.classList.remove('hidden');
        App.elements.app.classList.add('hidden');
        App.elements.loginForm.reset();
    }

    function showApp() {
        App.elements.loginPage.classList.add('hidden');
        App.elements.app.classList.remove('hidden');
        
        // Заполняем информацию о пользователе
        App.elements.userAvatar.textContent = App.user.initials || App.user.name.charAt(0);
        App.elements.userName.textContent = App.user.name;
        App.elements.userPosition.textContent = App.user.position;
        App.elements.welcomeText.textContent = 'Добро пожаловать, ' + App.user.name;
        
        // Показываем/скрываем элементы в зависимости от роли
        const isManagement = App.user.role === 'director' || App.user.role === 'gip';
        App.elements.employeesNav.classList.toggle('hidden', !isManagement);
        App.elements.newProjectBtn.classList.toggle('hidden', !isManagement);
        App.elements.newEmployeeBtn.classList.toggle('hidden', App.user.role !== 'director');
        
        // Загружаем данные
        loadDashboardStats();
        loadProjects();
        loadEmployees();
        loadTasks();
        
        // Показываем дашборд
        showPage('dashboard');
    }

    function showLoginError(message) {
        App.elements.loginError.querySelector('span').textContent = message;
        App.elements.loginError.classList.remove('hidden');
    }

    function hideLoginError() {
        App.elements.loginError.classList.add('hidden');
    }

    function setLoading(loading) {
        App.elements.loginBtnText.classList.toggle('hidden', loading);
        App.elements.loginBtnLoader.classList.toggle('hidden', !loading);
    }

    // ============================================================================
    // НАВИГАЦИЯ
    // ============================================================================

    function showPage(pageName) {
        // Скрываем все страницы
        App.elements.pages.forEach(page => page.classList.remove('active'));
        
        // Показываем нужную страницу
        const page = document.getElementById(pageName + '-page');
        if (page) page.classList.add('active');
        
        // Обновляем навигацию
        App.elements.sidebarItems.forEach(item => {
            const isActive = item.dataset.nav === pageName || 
                           (item.dataset.nav === 'projects' && (pageName === 'project' || pageName === 'section'));
            item.classList.toggle('active', isActive);
        });
        
        // Закрываем мобильное меню
        closeMobileMenu();
    }

    function showModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) modal.classList.add('active');
    }

    function closeModals() {
        document.querySelectorAll('.modal').forEach(modal => {
            modal.classList.remove('active');
        });
    }

    function toggleMobileMenu() {
        App.elements.sidebar.classList.toggle('open');
        App.elements.overlay.classList.toggle('active');
    }

    function closeMobileMenu() {
        App.elements.sidebar.classList.remove('open');
        App.elements.overlay.classList.remove('active');
    }

    // ============================================================================
    // ДАШБОРД
    // ============================================================================

    function loadDashboardStats() {
        apiRequest('get_dashboard_stats')
            .then(response => {
                if (response.success) {
                    const stats = response.data;
                    App.elements.statTotalProjects.textContent = stats.total_projects || 0;
                    App.elements.statInProgress.textContent = stats.in_progress || 0;
                    App.elements.statCompletedSections.innerHTML = 
                        `${stats.completed_sections || 0}<span class="text-lg text-slate-400">/${stats.total_sections || 0}</span>`;
                    App.elements.statEmployees.textContent = stats.total_employees || 0;
                    
                    // Бейдж задач
                    if (stats.my_tasks > 0) {
                        App.elements.tasksBadge.textContent = stats.my_tasks;
                        App.elements.tasksBadge.classList.remove('hidden');
                    } else {
                        App.elements.tasksBadge.classList.add('hidden');
                    }
                }
            })
            .catch(() => {});
    }

    function renderDashboard() {
        // Проекты на дашборде
        const projectsHtml = App.projects.slice(0, 5).map(project => `
            <div class="p-4 rounded-xl border border-slate-100 hover:bg-slate-50 cursor-pointer transition-all" 
                 onclick="ProKBOpenProject(${project.id})">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-slate-800 truncate">${escapeHtml(project.name)}</p>
                        <p class="text-sm text-slate-500 truncate">${escapeHtml(project.address || '')}</p>
                    </div>
                    <span class="text-sm text-slate-400 flex-shrink-0 ml-2">до ${formatDate(project.deadline)}</span>
                </div>
                <div class="progress-bar">
                    <div class="progress-bar-fill" style="width: ${project.progress}%"></div>
                </div>
                <p class="text-xs text-slate-400 mt-2">${project.sections_completed} из ${project.sections_total} разделов готово</p>
            </div>
        `).join('');
        
        App.elements.dashboardProjects.innerHTML = projectsHtml || 
            '<div class="empty-state"><p>Нет активных проектов</p></div>';
        
        // Задачи на дашборде
        const myTasks = App.tasks.filter(t => t.assignee_id == App.user.id && t.status !== 'completed').slice(0, 5);
        const tasksHtml = myTasks.map(task => `
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                <p class="text-sm font-medium text-slate-700">${escapeHtml(task.title)}</p>
                <div class="flex items-center justify-between mt-2">
                    <span class="badge ${App.statusLabels[task.status].class}">${App.statusLabels[task.status].label}</span>
                    <span class="text-xs text-slate-400">${task.deadline ? 'до ' + formatDate(task.deadline) : ''}</span>
                </div>
            </div>
        `).join('');
        
        App.elements.dashboardTasks.innerHTML = tasksHtml || 
            '<div class="empty-state"><p>Нет назначенных задач</p></div>';
    }

    // ============================================================================
    // ПРОЕКТЫ
    // ============================================================================

    function loadProjects() {
        apiRequest('get_projects')
            .then(response => {
                if (response.success) {
                    App.projects = response.data;
                    renderProjects();
                    renderDashboard();
                }
            })
            .catch(() => showToast('Ошибка загрузки проектов', 'error'));
    }

    function renderProjects() {
        let filtered = [...App.projects];
        
        // Фильтр по поиску
        const search = App.elements.projectsSearch.value.toLowerCase();
        if (search) {
            filtered = filtered.filter(p => 
                p.name.toLowerCase().includes(search) || 
                (p.address && p.address.toLowerCase().includes(search))
            );
        }
        
        // Фильтр по типу
        const type = App.elements.projectsFilterType.value;
        if (type) {
            filtered = filtered.filter(p => p.type === type);
        }
        
        const html = filtered.map(project => {
            const expertiseLabel = project.expertise === 'state' ? 'Гос. экспертиза' : 
                                  project.expertise === 'non_state' ? 'Негос. экспертиза' : null;
            
            return `
                <div onclick="ProKBOpenProject(${project.id})" class="card p-6 cursor-pointer">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex-1 min-w-0">
                            <h3 class="text-lg font-semibold text-slate-800">${escapeHtml(project.name)}</h3>
                            <p class="text-slate-500 text-sm mt-1">${escapeHtml(project.address || '')}</p>
                        </div>
                        ${expertiseLabel ? 
                            `<span class="text-xs px-3 py-1 rounded-full flex-shrink-0 ml-2 ${project.expertise === 'state' ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600'}">${expertiseLabel}</span>` : 
                            ''}
                    </div>
                    <div class="flex items-center gap-4 text-sm text-slate-500 mb-4">
                        <span>${App.projectTypes[project.type] || project.type}</span>
                        <span class="text-slate-300">|</span>
                        <span>Дедлайн: ${formatDate(project.deadline)}</span>
                    </div>
                    <div class="flex gap-2 mb-4">
                        <span class="badge status-completed">${project.sections_completed} готово</span>
                        <span class="badge status-in-progress">${project.sections_in_progress} в работе</span>
                        <span class="badge status-not-started">${project.sections_total - project.sections_completed - project.sections_in_progress} не начато</span>
                    </div>
                    <div class="flex gap-2 flex-wrap">
                        ${project.sections.slice(0, 6).map(section => `
                            <span class="text-xs px-2 py-1 rounded-lg ${section.status === 'completed' ? 'bg-green-50 text-green-600' : section.status === 'in_progress' ? 'bg-blue-50 text-blue-600' : 'bg-slate-100 text-slate-500'}">${section.code}</span>
                        `).join('')}
                        ${project.sections.length > 6 ? `<span class="text-xs px-2 py-1 rounded-lg bg-slate-100 text-slate-500">+${project.sections.length - 6}</span>` : ''}
                    </div>
                </div>
            `;
        }).join('');
        
        App.elements.projectsList.innerHTML = html || 
            '<div class="empty-state"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg><p>Проекты не найдены</p></div>';
    }

    function openProject(projectId) {
        const project = App.projects.find(p => p.id === projectId);
        if (!project) return;
        
        App.currentProject = project;
        
        // Загружаем полные данные
        apiRequest('get_project', { project_id: projectId })
            .then(response => {
                if (response.success) {
                    App.currentProject = response.data;
                    renderProjectPage();
                    showPage('project');
                }
            })
            .catch(() => showToast('Ошибка загрузки проекта', 'error'));
    }

    function renderProjectPage() {
        const project = App.currentProject;
        const isManagement = App.user.role === 'director' || App.user.role === 'gip';
        const expertiseLabel = project.expertise === 'state' ? 'Государственная' : 
                              project.expertise === 'non_state' ? 'Негосударственная' : 'Не требуется';
        
        App.elements.projectTitle.textContent = project.name;
        App.elements.projectAddress.textContent = project.address || '';
        
        App.elements.projectInfo.innerHTML = `
            <div class="grid grid-cols-4 gap-6">
                <div>
                    <p class="text-sm text-slate-500 mb-1">Тип работ</p>
                    <p class="font-medium text-slate-800">${App.projectTypes[project.type] || project.type}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500 mb-1">Срок выполнения</p>
                    <p class="font-medium text-slate-800">${formatDate(project.deadline)}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500 mb-1">Экспертиза</p>
                    <p class="font-medium text-slate-800">${expertiseLabel}</p>
                </div>
                <div>
                    <p class="text-sm text-slate-500 mb-1">Дата создания</p>
                    <p class="font-medium text-slate-800">${project.created_at}</p>
                </div>
            </div>
            ${isManagement ? `
                <div class="mt-6 pt-6 border-t border-slate-100 grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-sm text-slate-500 mb-1">Контактное лицо заказчика</p>
                        <p class="font-medium text-slate-800">${escapeHtml(project.customer_contact || '—')}</p>
                    </div>
                    <div>
                        <p class="text-sm text-slate-500 mb-1">Телефон</p>
                        <p class="font-medium text-slate-800">${escapeHtml(project.customer_phone || '—')}</p>
                    </div>
                </div>
            ` : ''}
        `;
        
        App.elements.projectSections.innerHTML = project.sections.map(section => `
            <div onclick="ProKBOpenSection(${section.id})" class="card p-5 cursor-pointer">
                <div class="flex justify-between items-start">
                    <div class="flex items-center gap-4">
                        <div class="section-badge ${section.status === 'completed' ? 'bg-green-50 text-green-600' : section.status === 'in_progress' ? 'bg-blue-50 text-blue-600' : 'bg-slate-100 text-slate-500'}">
                            ${section.code}
                        </div>
                        <div>
                            <p class="font-medium text-slate-800">${section.description || section.code}</p>
                            ${section.assignee ? `<p class="text-sm text-slate-500 mt-1">Ответственный: ${section.assignee.name}</p>` : ''}
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        ${section.has_new_messages ? '<span class="badge bg-red-500 text-white">Новые сообщения</span>' : ''}
                        <span class="badge ${App.statusLabels[section.status].class}">${App.statusLabels[section.status].label}</span>
                    </div>
                </div>
                ${section.status === 'in_progress' && section.started_at ? `
                    <div class="mt-4 pt-4 border-t border-slate-100 flex justify-between items-center">
                        <p class="text-sm text-slate-500">В работе с ${formatDate(section.started_at)}</p>
                    </div>
                ` : ''}
            </div>
        `).join('');
    }

    function backToProject() {
        if (App.currentProject) {
            renderProjectPage();
            showPage('project');
        }
    }

    // ============================================================================
    // РАЗДЕЛЫ
    // ============================================================================

    function openSection(sectionId) {
        const section = App.currentProject.sections.find(s => s.id === sectionId);
        if (!section) return;
        
        App.currentSection = section;
        
        apiRequest('get_messages', { section_id: sectionId })
            .then(response => {
                if (response.success) {
                    App.currentSection.messages = response.data;
                    renderSectionPage();
                    showPage('section');
                }
            })
            .catch(() => {
                App.currentSection.messages = [];
                renderSectionPage();
                showPage('section');
            });
    }

    function renderSectionPage() {
        const section = App.currentSection;
        const project = App.currentProject;
        const isManagement = App.user.role === 'director' || App.user.role === 'gip';
        
        App.elements.sectionTitle.textContent = 'Раздел ' + section.code;
        App.elements.sectionProjectName.textContent = project.name;
        
        // Информация о разделе
        App.elements.sectionInfo.innerHTML = `
            <div class="space-y-5">
                <div>
                    <p class="text-sm text-slate-500 mb-2">Статус</p>
                    <select id="section-status-select" class="input-field w-full bg-white" ${!isManagement && section.assignee_id != App.user.id ? 'disabled' : ''}>
                        <option value="not_started" ${section.status === 'not_started' ? 'selected' : ''}>Не начато</option>
                        <option value="in_progress" ${section.status === 'in_progress' ? 'selected' : ''}>В работе</option>
                        <option value="completed" ${section.status === 'completed' ? 'selected' : ''}>Готово</option>
                        <option value="revision" ${section.status === 'revision' ? 'selected' : ''}>На доработке</option>
                    </select>
                </div>
                ${section.assignee ? `
                    <div>
                        <p class="text-sm text-slate-500 mb-2">Ответственный</p>
                        <div class="flex items-center gap-3">
                            <div class="avatar avatar-sm bg-slate-200 text-slate-600">${section.assignee.initials}</div>
                            <span class="text-sm text-slate-700">${section.assignee.name}</span>
                        </div>
                    </div>
                ` : ''}
                ${section.status === 'in_progress' && section.started_at ? `
                    <div class="time-tracker">
                        <p class="text-sm font-medium text-blue-800">Время в работе</p>
                        <p class="text-2xl font-bold text-blue-900 mt-1">${getDaysSince(section.started_at)} дней</p>
                        <p class="text-xs text-blue-600 mt-1">Начало: ${formatDate(section.started_at)}</p>
                    </div>
                ` : ''}
                ${isManagement ? `
                    <div>
                        <label class="block text-sm text-slate-500 mb-2">Назначить ответственного</label>
                        <select id="section-assignee-select" class="input-field w-full bg-white">
                            <option value="">Выберите сотрудника</option>
                            ${App.employees.map(e => `<option value="${e.id}" ${section.assignee_id == e.id ? 'selected' : ''}>${e.name} (${e.position})</option>`).join('')}
                        </select>
                    </div>
                ` : ''}
                <div>
                    <p class="text-sm text-slate-500 mb-2">Описание</p>
                    <p class="text-sm text-slate-700 bg-slate-50 p-3 rounded-xl">${section.description || section.code}</p>
                </div>
            </div>
        `;
        
        // Обработчики изменения
        const statusSelect = document.getElementById('section-status-select');
        if (statusSelect) {
            statusSelect.addEventListener('change', function() {
                updateSectionStatus(section.id, this.value);
            });
        }
        
        const assigneeSelect = document.getElementById('section-assignee-select');
        if (assigneeSelect) {
            assigneeSelect.addEventListener('change', function() {
                assignSection(section.id, this.value);
            });
        }
        
        // Сообщения
        const messages = section.messages || [];
        App.elements.sectionMessages.innerHTML = messages.length ? messages.map(msg => `
            <div class="message-card ${msg.is_critical && !msg.is_resolved ? 'message-critical' : ''}">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center gap-3">
                        <div class="avatar avatar-sm bg-slate-200 text-slate-600">${msg.author ? msg.author.initials : '?'}</div>
                        <div>
                            <p class="font-medium text-sm text-slate-800">${msg.author ? msg.author.name : 'Неизвестный'}</p>
                            <p class="text-xs text-slate-400">${msg.date}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        ${msg.is_critical && !msg.is_resolved ? '<span class="badge bg-red-500 text-white">КРИТИЧНО</span>' : ''}
                        ${msg.is_resolved ? '<span class="badge bg-green-500 text-white">Решено</span>' : ''}
                    </div>
                </div>
                <p class="text-sm text-slate-700">${escapeHtml(msg.content)}</p>
            </div>
        `).join('') : '<div class="text-center text-slate-400 py-8">Нет сообщений</div>';
    }

    function updateSectionStatus(sectionId, status) {
        apiRequest('update_section_status', { section_id: sectionId, status: status })
            .then(response => {
                if (response.success) {
                    showToast('Статус обновлён', 'success');
                    // Обновляем локальные данные
                    const section = App.currentProject.sections.find(s => s.id === sectionId);
                    if (section) section.status = status;
                }
            })
            .catch(() => showToast('Ошибка обновления статуса', 'error'));
    }

    function assignSection(sectionId, assigneeId) {
        apiRequest('assign_section', { section_id: sectionId, assignee_id: assigneeId })
            .then(response => {
                if (response.success) {
                    showToast('Ответственный назначен', 'success');
                    // Обновляем локальные данные
                    const section = App.currentProject.sections.find(s => s.id === sectionId);
                    if (section && assigneeId) {
                        section.assignee_id = assigneeId;
                        section.assignee = App.employees.find(e => e.id == assigneeId);
                    }
                }
            })
            .catch(() => showToast('Ошибка назначения', 'error'));
    }

    function handleSendMessage(e) {
        e.preventDefault();
        
        const content = App.elements.messageContent.value.trim();
        const isCritical = App.elements.messageCritical.checked;
        
        if (!content) return;
        
        apiRequest('send_message', {
            section_id: App.currentSection.id,
            content: content,
            is_critical: isCritical
        })
        .then(response => {
            if (response.success) {
                App.elements.messageContent.value = '';
                App.elements.messageCritical.checked = false;
                showToast('Сообщение отправлено', 'success');
                
                // Перезагружаем сообщения
                openSection(App.currentSection.id);
            }
        })
        .catch(() => showToast('Ошибка отправки сообщения', 'error'));
    }

    // ============================================================================
    // СОТРУДНИКИ
    // ============================================================================

    function loadEmployees() {
        apiRequest('get_employees')
            .then(response => {
                if (response.success) {
                    App.employees = response.data;
                    renderEmployees();
                    updateTaskSelects();
                }
            })
            .catch(() => {});
    }

    function renderEmployees() {
        let filtered = [...App.employees];
        
        const search = App.elements.employeesSearch.value.toLowerCase();
        if (search) {
            filtered = filtered.filter(e => 
                e.name.toLowerCase().includes(search) || 
                e.email.toLowerCase().includes(search) ||
                (e.position && e.position.toLowerCase().includes(search))
            );
        }
        
        const html = filtered.map(employee => {
            // Считаем статистику
            let activeCount = 0;
            let completedCount = 0;
            
            App.projects.forEach(project => {
                project.sections.forEach(section => {
                    if (section.assignee_id == employee.id) {
                        if (section.status === 'in_progress') activeCount++;
                        if (section.status === 'completed') completedCount++;
                    }
                });
            });
            
            return `
                <div class="card p-5">
                    <div class="flex items-start gap-4">
                        <div class="avatar avatar-lg text-white" style="background: ${employee.avatar_color || '#64748b'}">
                            ${employee.initials}
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-slate-800">${escapeHtml(employee.name)}</h3>
                            <p class="text-slate-500 text-sm">${escapeHtml(employee.position || '')}</p>
                            <p class="text-slate-400 text-xs mt-1">${escapeHtml(employee.email)}</p>
                            ${employee.competencies && employee.competencies.length ? `
                                <div class="mt-3">
                                    <p class="text-xs text-slate-500 mb-1">Компетенции</p>
                                    <div class="flex gap-1 flex-wrap">
                                        ${employee.competencies.map(c => `<span class="text-xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded-lg">${c}</span>`).join('')}
                                    </div>
                                </div>
                            ` : ''}
                        </div>
                        <div class="text-right flex-shrink-0">
                            <div class="flex gap-2">
                                <span class="badge status-in-progress">${activeCount} в работе</span>
                                <span class="badge status-completed">${completedCount} выполнено</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
        
        App.elements.employeesList.innerHTML = html || 
            '<div class="empty-state"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg><p>Сотрудники не найдены</p></div>';
    }

    // ============================================================================
    // ЗАДАЧИ
    // ============================================================================

    function loadTasks() {
        const filter = App.elements.tasksFilter.value;
        const statusFilter = App.elements.tasksStatusFilter.value;
        
        apiRequest('get_tasks', { filter: filter, status: statusFilter })
            .then(response => {
                if (response.success) {
                    let tasks = response.data;
                    
                    if (statusFilter) {
                        tasks = tasks.filter(t => t.status === statusFilter);
                    }
                    
                    App.tasks = tasks;
                    renderTasks();
                    renderDashboard();
                }
            })
            .catch(() => showToast('Ошибка загрузки задач', 'error'));
    }

    function renderTasks() {
        const html = App.tasks.map(task => {
            const project = App.projects.find(p => p.id === task.project_id);
            
            return `
                <div class="card p-5">
                    <div class="flex justify-between items-start">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-medium text-slate-800">${escapeHtml(task.title)}</h3>
                            ${project ? `<p class="text-sm text-slate-500 mt-1">${escapeHtml(project.name)}</p>` : ''}
                            ${task.description ? `<p class="text-sm text-slate-400 mt-2">${escapeHtml(task.description)}</p>` : ''}
                            <div class="flex items-center gap-4 mt-3 text-sm text-slate-400">
                                ${task.author ? `<span>Постановщик: ${task.author.name}</span>` : ''}
                                ${task.assignee ? `<span>Исполнитель: ${task.assignee.name}</span>` : ''}
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0 ml-4">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="badge ${App.statusLabels[task.status].class}">${App.statusLabels[task.status].label}</span>
                                <span class="badge ${App.priorityLabels[task.priority].class}">${App.priorityLabels[task.priority].label}</span>
                            </div>
                            <p class="text-xs text-slate-400">${task.deadline ? 'До ' + formatDate(task.deadline) : ''}</p>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
        
        App.elements.tasksList.innerHTML = html || 
            '<div class="empty-state"><svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg><p>Задачи не найдены</p></div>';
    }

    function openNewTaskModal() {
        updateTaskSelects();
        showModal('new-task-modal');
    }

    function updateTaskSelects() {
        // Список проектов
        const projectSelect = document.getElementById('task-project-select');
        if (projectSelect) {
            projectSelect.innerHTML = '<option value="">Без проекта</option>' + 
                App.projects.map(p => `<option value="${p.id}">${escapeHtml(p.name)}</option>`).join('');
        }
        
        // Список исполнителей
        const assigneeSelect = document.getElementById('task-assignee-select');
        if (assigneeSelect) {
            assigneeSelect.innerHTML = '<option value="">Выберите исполнителя</option>' + 
                App.employees.map(e => `<option value="${e.id}">${escapeHtml(e.name)} (${escapeHtml(e.position)})</option>`).join('');
        }
    }

    // ============================================================================
    // ОБРАБОТЧИКИ ФОРМ
    // ============================================================================

    function handleCreateProject(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        
        const data = {
            name: formData.get('name'),
            address: formData.get('address'),
            type: formData.get('type'),
            deadline: formData.get('deadline'),
            customer_contact: formData.get('customer_contact'),
            customer_phone: formData.get('customer_phone'),
            expertise: formData.get('expertise'),
            sections: JSON.stringify(formData.getAll('sections[]'))
        };
        
        apiRequest('create_project', data)
            .then(response => {
                if (response.success) {
                    closeModals();
                    form.reset();
                    showToast('Проект создан', 'success');
                    loadProjects();
                } else {
                    showToast(response.data.message || 'Ошибка создания проекта', 'error');
                }
            })
            .catch(() => showToast('Ошибка соединения', 'error'));
    }

    function handleCreateEmployee(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        
        const data = {
            name: formData.get('name'),
            email: formData.get('email'),
            position: formData.get('position'),
            role: formData.get('role'),
            competencies: JSON.stringify(formData.getAll('competencies[]'))
        };
        
        apiRequest('create_employee', data)
            .then(response => {
                if (response.success) {
                    closeModals();
                    form.reset();
                    showToast('Сотрудник создан', 'success');
                    loadEmployees();
                } else {
                    showToast(response.data.message || 'Ошибка создания сотрудника', 'error');
                }
            })
            .catch(() => showToast('Ошибка соединения', 'error'));
    }

    function handleCreateTask(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        
        const data = {
            title: formData.get('title'),
            description: formData.get('description'),
            project_id: formData.get('project_id'),
            assignee_id: formData.get('assignee_id'),
            deadline: formData.get('deadline'),
            priority: formData.get('priority')
        };
        
        apiRequest('create_task', data)
            .then(response => {
                if (response.success) {
                    closeModals();
                    form.reset();
                    showToast('Задача создана', 'success');
                    loadTasks();
                } else {
                    showToast(response.data.message || 'Ошибка создания задачи', 'error');
                }
            })
            .catch(() => showToast('Ошибка соединения', 'error'));
    }

    // ============================================================================
    // API ЗАПРОСЫ
    // ============================================================================

    function apiRequest(action, data = {}) {
        // Проверяем, что объект prokb существует
        if (typeof prokb === 'undefined') {
            console.error('prokb object not found! AJAX will fail.');
            return Promise.reject(new Error('Конфигурация не загружена'));
        }
        
        const url = prokb.ajax_url;
        const body = new FormData();
        
        body.append('action', 'prokb_' + action);
        body.append('nonce', prokb.nonce);
        
        for (const key in data) {
            if (data[key] !== null && data[key] !== undefined) {
                body.append(key, data[key]);
            }
        }
        
        return fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            body: body
        })
        .then(response => {
            // Проверяем статус ответа
            if (!response.ok) {
                throw new Error('HTTP error: ' + response.status);
            }
            return response.text();
        })
        .then(text => {
            // Пытаемся распарсить JSON
            try {
                return JSON.parse(text);
            } catch (e) {
                console.error('Invalid JSON response:', text);
                throw new Error('Неверный ответ сервера');
            }
        })
        .catch(error => {
            console.error('API Error:', error);
            throw error;
        });
    }

    // ============================================================================
    // УТИЛИТЫ
    // ============================================================================

    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                ${type === 'success' ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />' :
                  type === 'error' ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />' :
                  type === 'warning' ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />' :
                  '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />'}
            </svg>
            <span>${escapeHtml(message)}</span>
        `;
        
        App.elements.toastContainer.appendChild(toast);
        
        setTimeout(() => {
            toast.classList.add('removing');
            setTimeout(() => toast.remove(), 300);
        }, 3000);
    }

    function formatDate(dateStr) {
        if (!dateStr) return '—';
        
        const date = new Date(dateStr);
        return date.toLocaleDateString('ru-RU');
    }

    function getDaysSince(dateStr) {
        if (!dateStr) return 0;
        
        const date = new Date(dateStr);
        const now = new Date();
        const diff = Math.floor((now - date) / (1000 * 60 * 60 * 24));
        
        return Math.max(0, diff);
    }

    function escapeHtml(str) {
        if (!str) return '';
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // ============================================================================
    // ГЛОБАЛЬНЫЕ ФУНКЦИИ
    // ============================================================================

    window.ProKBOpenProject = openProject;
    window.ProKBOpenSection = openSection;

    // ============================================================================
    // ЗАПУСК
    // ============================================================================

    document.addEventListener('DOMContentLoaded', init);

})();
