<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICPAZ - Gestión de Capacitaciones v2.0</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary: #0d6efd;
            --success: #198754;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #0dcaf0;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .navbar { background: linear-gradient(90deg, #0d47a1 0%, #0d6efd 100%); box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; }
        .container-main { background: rgba(255, 255, 255, 0.97); border-radius: 16px; padding: 30px; margin: 20px auto; max-width: 1400px; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); }
        .card { border: none; box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12); transition: all 0.3s ease; border-radius: 12px; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(0, 0, 0, 0.18); }
        .card-header { border-bottom: 3px solid var(--primary); font-weight: 600; padding: 16px 20px; }
        .btn { font-weight: 600; border-radius: 8px; transition: all 0.2s ease; }
        .form-label { font-weight: 600; color: #0d47a1; margin-bottom: 8px; }
        .form-control, .form-select { border-radius: 8px; border: 2px solid #e0e0e0; padding: 10px 12px; transition: all 0.2s ease; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25); }
        .badge { padding: 8px 12px; border-radius: 6px; font-weight: 600; }
        h2 { color: white; text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); margin-bottom: 30px; }
        h3, h5 { color: #0d47a1; font-weight: 700; margin-bottom: 20px; }
        .kpi-card { text-align: center; padding: 25px; color: white; font-weight: 600; border-radius: 12px; }
        .page { display: none; }
        .page.active { display: block; animation: fadeIn 0.3s ease; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        .sidebar-nav { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px; }
        .nav-btn { padding: 10px 16px; border-radius: 8px; border: 2px solid #e0e0e0; background: white; cursor: pointer; font-weight: 600; color: #0d47a1; transition: all 0.2s ease; }
        .nav-btn:hover { border-color: var(--primary); color: white; background: var(--primary); }
        .nav-btn.active { background: var(--primary); color: white; border-color: var(--primary); }
        .table-hover tbody tr:hover { background: rgba(13, 110, 253, 0.1); }
        .list-group-item { border: 1px solid #e0e0e0; border-radius: 8px; margin-bottom: 8px; }
        .instructor-badge { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .participant-badge { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white; }
        .group-badge { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white; }
        .attendance-check { cursor: pointer; padding: 8px 12px; border-radius: 6px; background: #e7f3ff; color: var(--primary); font-weight: 600; transition: all 0.2s ease; }
        .attendance-check:hover { background: var(--primary); color: white; }
        .attendance-check.checked { background: #d1e7dd; color: #198754; }
        .topic-item { background: #f8f9fa; padding: 12px; border-radius: 8px; margin-bottom: 8px; display: flex; justify-content: space-between; align-items: center; }
        .topic-item.completed { background: #d1e7dd; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="javascript:showSection('dashboard')">🏛️ ICPAZ v2.0</a>
        <div class="navbar-nav ms-auto d-flex align-items-center">
            <span class="nav-link text-white me-3" id="userDisplay" style="display:none;">👤 <span id="userName"></span></span>
            <span class="badge bg-info me-3" id="userRole" style="display:none;"></span>
            <button class="btn btn-outline-light btn-sm" id="logoutBtn" onclick="logout()" style="display:none;">Salir</button>
        </div>
    </div>
</nav>

<div class="container-main">

    <!-- LOGIN -->
    <div id="login" class="page active">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card border-primary border-3">
                    <div class="card-body p-5">
                        <h3 class="text-center mb-1">🔐 Acceso ICPAZ</h3>
                        <p class="text-muted text-center mb-4" style="font-size: 0.9rem;">
                            Demo: <code>admin@icpaz.mx</code> (Admin) | <code>juan@icpaz.mx</code> (Instructor)
                        </p>
                        <form onsubmit="handleLogin(event)">
                            <div class="mb-3">
                                <label class="form-label">📧 Email</label>
                                <input type="email" id="loginEmail" class="form-control" placeholder="admin@icpaz.mx" value="admin@icpaz.mx" required autofocus>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">🔒 Contraseña</label>
                                <input type="password" id="loginPassword" class="form-control" placeholder="••••••••" value="password123" required>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">Acceder</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- DASHBOARD -->
    <div id="dashboard" class="page">
        <h2>📊 Panel de Control ICPAZ</h2>
        <div class="row mb-4">
            <div class="col-md-3 mb-3">
                <div class="card kpi-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <h5>Instructores</h5>
                    <div class="display-5" id="kpiInstructors">0</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card kpi-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <h5>Participantes</h5>
                    <div class="display-5" id="kpiParticipants">0</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card kpi-card" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <h5>Grupos</h5>
                    <div class="display-5" id="kpiGroups">0</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card kpi-card" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
                    <h5>Comunidades</h5>
                    <div class="display-5" id="kpiCommunities">0</div>
                </div>
            </div>
        </div>

        <div class="sidebar-nav">
            <button class="nav-btn" onclick="showSection('instructors')">👨‍🏫 Instructores</button>
            <button class="nav-btn" onclick="showSection('communities')">🏘️ Comunidades</button>
            <button class="nav-btn" onclick="showSection('participants')">👥 Participantes</button>
            <button class="nav-btn" onclick="showSection('groups')">📋 Grupos</button>
            <button class="nav-btn" onclick="showSection('topics')">📚 Temas</button>
            <button class="nav-btn" onclick="showSection('mygroups')">👨‍🏫 Mis Grupos</button>
        </div>

        <div id="dashboardContent"></div>
    </div>

    <!-- INSTRUCTORS -->
    <div id="instructors" class="page">
        <h3>👨‍🏫 Catálogo de Instructores</h3>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">➕ Nuevo Instructor</div>
                    <div class="card-body">
                        <form onsubmit="handleAddInstructor(event)">
                            <div class="mb-2">
                                <label class="form-label">Nombre Completo</label>
                                <input type="text" id="instName" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Email</label>
                                <input type="email" id="instEmail" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Cédula/RFC</label>
                                <input type="text" id="instCedula" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Teléfono</label>
                                <input type="tel" id="instPhone" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Especialización</label>
                                <input type="text" id="instSpec" class="form-control" placeholder="Ej: Paz comunitaria, Seguridad">
                            </div>
                            <button type="submit" class="btn btn-success w-100">Registrar</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Lista de Instructores</div>
                    <div class="card-body">
                        <div id="instructorsList"></div>
                    </div>
                </div>
            </div>
        </div>
        <button class="btn btn-outline-secondary" onclick="showSection('dashboard')">← Volver</button>
    </div>

    <!-- COMMUNITIES -->
    <div id="communities" class="page">
        <h3>🏘️ Catálogo de Comunidades</h3>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">➕ Nueva Comunidad</div>
                    <div class="card-body">
                        <form onsubmit="handleAddCommunity(event)">
                            <div class="mb-2">
                                <label class="form-label">Tipo de Comunidad</label>
                                <select id="commType" class="form-select" required>
                                    <option value="">Seleccionar...</option>
                                    <option value="ESCUELA">🏫 Escuela</option>
                                    <option value="FE">✝️ Comunidad de Fe</option>
                                    <option value="VECINAL">🏘️ Comunidad Vecinal</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Nombre</label>
                                <input type="text" id="commName" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Ubicación</label>
                                <input type="text" id="commLocation" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Persona de Contacto</label>
                                <input type="text" id="commContact" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Teléfono</label>
                                <input type="tel" id="commPhone" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Registrar</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Lista de Comunidades</div>
                    <div class="card-body">
                        <div id="communitiesList"></div>
                    </div>
                </div>
            </div>
        </div>
        <button class="btn btn-outline-secondary" onclick="showSection('dashboard')">← Volver</button>
    </div>

    <!-- PARTICIPANTS -->
    <div id="participants" class="page">
        <h3>👥 Catálogo de Participantes</h3>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">➕ Nuevo Participante</div>
                    <div class="card-body">
                        <form onsubmit="handleAddParticipant(event)">
                            <div class="mb-2">
                                <label class="form-label">Nombre Completo</label>
                                <input type="text" id="partName" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Email</label>
                                <input type="email" id="partEmail" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Cédula</label>
                                <input type="text" id="partCedula" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Teléfono</label>
                                <input type="tel" id="partPhone" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Comunidad</label>
                                <select id="partCommunity" class="form-select" required>
                                    <option value="">Seleccionar...</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Registrar</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Lista de Participantes</div>
                    <div class="card-body">
                        <div id="participantsList"></div>
                    </div>
                </div>
            </div>
        </div>
        <button class="btn btn-outline-secondary" onclick="showSection('dashboard')">← Volver</button>
    </div>

    <!-- GROUPS -->
    <div id="groups" class="page">
        <h3>📋 Catálogo de Grupos</h3>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">➕ Nuevo Grupo</div>
                    <div class="card-body">
                        <form onsubmit="handleAddGroup(event)">
                            <div class="mb-2">
                                <label class="form-label">Nombre del Grupo</label>
                                <input type="text" id="grpName" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Instructor</label>
                                <select id="grpInstructor" class="form-select" required>
                                    <option value="">Seleccionar...</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Comunidad</label>
                                <select id="grpCommunity" class="form-select" required>
                                    <option value="">Seleccionar...</option>
                                </select>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Horario</label>
                                <select id="grpSchedule" class="form-select" required>
                                    <option value="MATUTINO">🌅 Matutino</option>
                                    <option value="VESPERTINO">🌞 Vespertino</option>
                                    <option value="NOCTORNO">🌙 Nocturno</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Participantes (seleccionar)</label>
                                <div id="grpParticipantsSelect" style="max-height: 200px; overflow-y: auto; border: 1px solid #e0e0e0; padding: 8px; border-radius: 6px;"></div>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Crear Grupo</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Lista de Grupos</div>
                    <div class="card-body">
                        <div id="groupsList"></div>
                    </div>
                </div>
            </div>
        </div>
        <button class="btn btn-outline-secondary" onclick="showSection('dashboard')">← Volver</button>
    </div>

    <!-- TOPICS -->
    <div id="topics" class="page">
        <h3>📚 Gestión de Temas</h3>
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">➕ Nuevo Tema</div>
                    <div class="card-body">
                        <form onsubmit="handleAddTopic(event)">
                            <div class="mb-2">
                                <label class="form-label">Nombre del Tema</label>
                                <input type="text" id="topicName" class="form-control" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label">Descripción</label>
                                <textarea id="topicDesc" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Horas (duración)</label>
                                <input type="number" id="topicHours" class="form-control" min="1" step="0.5" value="2" required>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Registrar Tema</button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Lista de Temas Disponibles</div>
                    <div class="card-body">
                        <div id="topicsList"></div>
                    </div>
                </div>
            </div>
        </div>
        <button class="btn btn-outline-secondary" onclick="showSection('dashboard')">← Volver</button>
    </div>

    <!-- MY GROUPS -->
    <div id="mygroups" class="page">
        <h3>👨‍🏫 Mis Grupos de Capacitación</h3>
        <div class="row" id="myGroupsContainer">
            <div class="col-12"><div class="alert alert-info">Cargando tus grupos...</div></div>
        </div>
        <button class="btn btn-outline-secondary" onclick="showSection('dashboard')">← Volver</button>
    </div>

    <!-- GROUP DETAIL -->
    <div id="groupdetail" class="page">
        <div id="groupDetailContent"></div>
        <button class="btn btn-outline-secondary" onclick="showSection('mygroups')">← Volver a Mis Grupos</button>
    </div>

</div>

<script>
    const store = {
        currentUser: null,
        instructors: [
            { id: 1, name: 'Juan Instructor', email: 'juan@icpaz.mx', cedula: 'JI123456', phone: '5551234567', specialization: 'Paz Comunitaria' },
            { id: 2, name: 'María Capacitadora', email: 'maria@icpaz.mx', cedula: 'MC654321', phone: '5559876543', specialization: 'Seguridad' }
        ],
        communities: [
            { id: 1, type: 'ESCUELA', name: 'Primaria San Juan de Abajo', location: 'Barrio Centro', contact: 'Juan Pérez', phone: '5551111111' },
            { id: 2, type: 'FE', name: 'Templo Las Joyas', location: 'Zona Norte', contact: 'Rosa García', phone: '5552222222' },
            { id: 3, type: 'VECINAL', name: 'Asociación El Mirador', location: 'Zona Sur', contact: 'Carlos López', phone: '5553333333' }
        ],
        participants: [
            { id: 1, name: 'Ana López', email: 'ana@email.com', cedula: 'AL111', phone: '5554444444', communityId: 1 },
            { id: 2, name: 'Carlos Ruiz', email: 'carlos@email.com', cedula: 'CR222', phone: '5555555555', communityId: 1 },
            { id: 3, name: 'Diana Martínez', email: 'diana@email.com', cedula: 'DM333', phone: '5556666666', communityId: 2 },
            { id: 4, name: 'Enrique Torres', email: 'enrique@email.com', cedula: 'ET444', phone: '5557777777', communityId: 2 }
        ],
        groups: [
            { 
                id: 1, 
                code: 'GRP-001', 
                name: 'Grupo Matutino San Juan', 
                instructorId: 1, 
                communityId: 1, 
                schedule: 'MATUTINO',
                participantIds: [1, 2],
                topicIds: [],
                attendance: {}
            },
            { 
                id: 2, 
                code: 'GRP-002', 
                name: 'Grupo Vespertino Las Joyas', 
                instructorId: 2, 
                communityId: 2, 
                schedule: 'VESPERTINO',
                participantIds: [3, 4],
                topicIds: [],
                attendance: {}
            }
        ],
        topics: [
            { id: 1, name: 'Introducción a la Paz', description: 'Conceptos básicos de paz comunitaria', hours: 2 },
            { id: 2, name: 'Resolución de Conflictos', description: 'Herramientas para resolver conflictos', hours: 3 },
            { id: 3, name: 'Liderazgo Comunitario', description: 'Desarrollo de habilidades de liderazgo', hours: 2 }
        ],
        nextInstructorId: 3,
        nextCommunityId: 4,
        nextParticipantId: 5,
        nextGroupId: 3,
        nextTopicId: 4
    };

    function handleLogin(e) {
        e.preventDefault();
        const email = document.getElementById('loginEmail').value;
        const password = document.getElementById('loginPassword').value;
        const users = {
            'admin@icpaz.mx': { name: 'Admin ICPAZ', role: 'admin' },
            'juan@icpaz.mx': { name: 'Juan Instructor', role: 'instructor', instructorId: 1 }
        };
        if (users[email] && password === 'password123') {
            store.currentUser = { email, ...users[email] };
            document.getElementById('userName').textContent = store.currentUser.name;
            document.getElementById('userRole').textContent = store.currentUser.role.toUpperCase();
            document.getElementById('userDisplay').style.display = 'flex';
            document.getElementById('logoutBtn').style.display = 'block';
            updateDashboard();
            showSection('dashboard');
        } else {
            alert('❌ Credenciales incorrectas');
        }
    }

    function logout() {
        store.currentUser = null;
        document.getElementById('userDisplay').style.display = 'none';
        document.getElementById('logoutBtn').style.display = 'none';
        showSection('login');
    }

    function showSection(section) {
        document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
        document.getElementById(section).classList.add('active');

        if (section === 'dashboard') {
            updateDashboard();
        } else if (section === 'instructors') {
            updateInstructorsList();
        } else if (section === 'communities') {
            updateCommunitiesList();
        } else if (section === 'participants') {
            updateParticipantsList();
            populateParticipantsSelect();
        } else if (section === 'groups') {
            updateGroupsList();
            populateGroupForms();
        } else if (section === 'topics') {
            updateTopicsList();
        } else if (section === 'mygroups') {
            updateMyGroups();
        }
    }

    function updateDashboard() {
        document.getElementById('kpiInstructors').textContent = store.instructors.length;
        document.getElementById('kpiParticipants').textContent = store.participants.length;
        document.getElementById('kpiGroups').textContent = store.groups.length;
        document.getElementById('kpiCommunities').textContent = store.communities.length;
    }

    function handleAddInstructor(e) {
        e.preventDefault();
        store.instructors.push({
            id: store.nextInstructorId++,
            name: document.getElementById('instName').value,
            email: document.getElementById('instEmail').value,
            cedula: document.getElementById('instCedula').value,
            phone: document.getElementById('instPhone').value,
            specialization: document.getElementById('instSpec').value
        });
        e.target.reset();
        updateInstructorsList();
        updateDashboard();
        alert('✅ Instructor registrado');
    }

    function updateInstructorsList() {
        let html = '';
        store.instructors.forEach(inst => {
            html += `
                <div class="list-group-item">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="mb-1">${inst.name}</h6>
                            <p class="mb-1"><small class="text-muted">📧 ${inst.email} | 📱 ${inst.phone}</small></p>
                            <p class="mb-0"><small>🎓 ${inst.specialization}</small></p>
                        </div>
                        <span class="instructor-badge badge">ID: ${inst.id}</span>
                    </div>
                </div>
            `;
        });
        document.getElementById('instructorsList').innerHTML = html || '<div class="alert alert-info">Sin instructores registrados</div>';
    }

    function handleAddCommunity(e) {
        e.preventDefault();
        store.communities.push({
            id: store.nextCommunityId++,
            type: document.getElementById('commType').value,
            name: document.getElementById('commName').value,
            location: document.getElementById('commLocation').value,
            contact: document.getElementById('commContact').value,
            phone: document.getElementById('commPhone').value
        });
        e.target.reset();
        updateCommunitiesList();
        updateDashboard();
        alert('✅ Comunidad registrada');
    }

    function updateCommunitiesList() {
        let html = '';
        const typeEmoji = { ESCUELA: '🏫', FE: '✝️', VECINAL: '🏘️' };
        store.communities.forEach(comm => {
            html += `
                <div class="list-group-item">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="mb-1">${typeEmoji[comm.type] || ''} ${comm.name}</h6>
                            <p class="mb-1"><small class="text-muted">📍 ${comm.location}</small></p>
                            <p class="mb-0"><small>👤 ${comm.contact} | 📱 ${comm.phone}</small></p>
                        </div>
                        <span class="badge bg-secondary">${comm.type}</span>
                    </div>
                </div>
            `;
        });
        document.getElementById('communitiesList').innerHTML = html || '<div class="alert alert-info">Sin comunidades registradas</div>';
    }

    function handleAddParticipant(e) {
        e.preventDefault();
        store.participants.push({
            id: store.nextParticipantId++,
            name: document.getElementById('partName').value,
            email: document.getElementById('partEmail').value,
            cedula: document.getElementById('partCedula').value,
            phone: document.getElementById('partPhone').value,
            communityId: parseInt(document.getElementById('partCommunity').value)
        });
        e.target.reset();
        updateParticipantsList();
        updateDashboard();
        alert('✅ Participante registrado');
    }

    function updateParticipantsList() {
        let html = '';
        store.participants.forEach(part => {
            const comm = store.communities.find(c => c.id === part.communityId);
            html += `
                <div class="list-group-item">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="mb-1">${part.name}</h6>
                            <p class="mb-1"><small class="text-muted">📧 ${part.email} | 📱 ${part.phone}</small></p>
                            <p class="mb-0"><small>🏘️ ${comm?.name || 'N/A'}</small></p>
                        </div>
                            <span class="participant-badge badge">ID: ${part.id}</span>
                    </div>
                </div>
            `;
        });
        document.getElementById('participantsList').innerHTML = html || '<div class="alert alert-info">Sin participantes registrados</div>';
    }

    function populateParticipantsSelect() {
        const select = document.getElementById('partCommunity');
        select.innerHTML = '<option value="">Seleccionar...</option>';
        store.communities.forEach(comm => {
            select.innerHTML += `<option value="${comm.id}">${comm.name}</option>`;
        });
    }

    function handleAddGroup(e) {
        e.preventDefault();
        const selectedParticipants = Array.from(document.querySelectorAll('input[name="groupParticipant"]:checked')).map(cb => parseInt(cb.value));
        store.groups.push({
            id: store.nextGroupId++,
            code: `GRP-${String(store.nextGroupId).padStart(3, '0')}`,
            name: document.getElementById('grpName').value,
            instructorId: parseInt(document.getElementById('grpInstructor').value),
            communityId: parseInt(document.getElementById('grpCommunity').value),
            schedule: document.getElementById('grpSchedule').value,
            participantIds: selectedParticipants,
            topicIds: [],
            attendance: {}
        });
        e.target.reset();
        updateGroupsList();
        updateDashboard();
        alert('✅ Grupo creado exitosamente');
    }

    function updateGroupsList() {
        let html = '';
        store.groups.forEach(grp => {
            const inst = store.instructors.find(i => i.id === grp.instructorId);
            const comm = store.communities.find(c => c.id === grp.communityId);
            const participants = grp.participantIds.map(pid => store.participants.find(p => p.id === pid));
            html += `
                <div class="list-group-item">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="mb-1">${grp.name} (${grp.code})</h6>
                            <p class="mb-1"><small class="text-muted">👨‍🏫 ${inst?.name || 'N/A'} | 🏘️ ${comm?.name || 'N/A'}</small></p>
                            <p class="mb-1"><small>⏰ ${grp.schedule}</small></p>
                        </div>
                        <span class="group-badge badge">${participants.length} participantes</span>
                    </div>
                    <small>Participantes: ${participants.map(p => p?.name).join(', ') || 'Ninguno'}</small>
                </div>
            `;
        });
        document.getElementById('groupsList').innerHTML = html || '<div class="alert alert-info">Sin grupos registrados</div>';
    }

    function populateGroupForms() {
        const instSelect = document.getElementById('grpInstructor');
        const commSelect = document.getElementById('grpCommunity');
        const partContainer = document.getElementById('grpParticipantsSelect');

        instSelect.innerHTML = '<option value="">Seleccionar...</option>';
        store.instructors.forEach(inst => {
            instSelect.innerHTML += `<option value="${inst.id}">${inst.name}</option>`;
        });

        commSelect.innerHTML = '<option value="">Seleccionar...</option>';
        store.communities.forEach(comm => {
            commSelect.innerHTML += `<option value="${comm.id}">${comm.name}</option>`;
        });

        let html = '';
        store.participants.forEach(part => {
            html += `
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="groupParticipant" value="${part.id}" id="part-${part.id}">
                    <label class="form-check-label" for="part-${part.id}">
                        ${part.name} <small class="text-muted">(${part.email})</small>
                    </label>
                </div>
            `;
        });
        partContainer.innerHTML = html || '<span class="text-muted">No hay participantes registrados</span>';
    }

    function handleAddTopic(e) {
        e.preventDefault();
        store.topics.push({
            id: store.nextTopicId++,
            name: document.getElementById('topicName').value,
            description: document.getElementById('topicDesc').value,
            hours: parseFloat(document.getElementById('topicHours').value)
        });
        e.target.reset();
        updateTopicsList();
        alert('✅ Tema registrado');
    }

    function updateTopicsList() {
        let html = '';
        store.topics.forEach(topic => {
            html += `
                <div class="topic-item">
                    <div>
                        <h6 class="mb-1">${topic.name}</h6>
                        <p class="mb-0"><small class="text-muted">${topic.description}</small></p>
                    </div>
                    <span class="badge bg-primary">${topic.hours}h</span>
                </div>
            `;
        });
        document.getElementById('topicsList').innerHTML = html || '<div class="alert alert-info">Sin temas registrados</div>';
    }

    function updateMyGroups() {
        if (store.currentUser?.role !== 'instructor') {
            document.getElementById('myGroupsContainer').innerHTML = '<div class="col-12"><div class="alert alert-warning">Solo instructores pueden ver esta sección</div></div>';
            return;
        }

        const myGrps = store.groups.filter(g => g.instructorId === store.currentUser.instructorId);
        let html = '';

        myGrps.forEach(grp => {
            const comm = store.communities.find(c => c.id === grp.communityId);
            const participants = grp.participantIds.map(pid => store.participants.find(p => p.id === pid));
            html += `
                <div class="col-md-6 mb-4">
                    <div class="card">
                        <div class="card-header">
                            <strong>${grp.name}</strong>
                            <span class="badge bg-primary float-end">${grp.code}</span>
                        </div>
                        <div class="card-body">
                            <p><small>🏘️ ${comm?.name}</small></p>
                            <p><small>⏰ ${grp.schedule}</small></p>
                            <p><small>👥 ${participants.length} participantes</small></p>
                            <button class="btn btn-sm btn-primary" onclick="openGroupDetail(${grp.id})">
                                📋 Abrir Grupo
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });

        document.getElementById('myGroupsContainer').innerHTML = html || '<div class="col-12"><div class="alert alert-info">No tienes grupos asignados</div></div>';
    }

    function openGroupDetail(groupId) {
        const grp = store.groups.find(g => g.id === groupId);
        const inst = store.instructors.find(i => i.id === grp.instructorId);
        const comm = store.communities.find(c => c.id === grp.communityId);
        const participants = grp.participantIds.map(pid => store.participants.find(p => p.id === pid));

        let html = `
            <h3>📋 ${grp.name} (${grp.code})</h3>
            
            <div class="row mb-4">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">✅ Pase de Lista - ${new Date().toLocaleDateString('es-MX')}</div>
                        <div class="card-body">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Participante</th>
                                        <th class="text-center">Entrada</th>
                                        <th class="text-center">Salida</th>
                                        <th class="text-center">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
        `;

        const today = new Date().toLocaleDateString('es-MX');
        participants.forEach(part => {
            const key = `${part.id}-${today}`;
            const attendanceRecord = grp.attendance[key] || { checkin: false, checkout: false };

            html += `
                <tr>
                    <td>${part.name}</td>
                    <td class="text-center">
                        <span class="attendance-check ${attendanceRecord.checkin ? 'checked' : ''}" onclick="toggleAttendance(${grp.id}, ${part.id}, 'checkin')">
                            ${attendanceRecord.checkin ? '✅' : '⭕'}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="attendance-check ${attendanceRecord.checkout ? 'checked' : ''}" onclick="toggleAttendance(${grp.id}, ${part.id}, 'checkout')">
                            ${attendanceRecord.checkout ? '✅' : '⭕'}
                        </span>
                    </td>
                    <td class="text-center">
                        <small><span class="badge bg-info">${part.email}</span></small>
                    </td>
                </tr>
            `;
        });

        html += `
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card mt-4">
                        <div class="card-header">📚 Temas Impartidos en este Grupo</div>
                        <div class="card-body">
                            <div id="groupTopicsContainer">
        `;

        if (grp.topicIds.length === 0) {
            html += '<p class="text-muted">No hay temas asignados aún</p>';
        } else {
            grp.topicIds.forEach(topicId => {
                const topic = store.topics.find(t => t.id === topicId);
                html += `
                    <div class="topic-item">
                        <div>
                            <h6 class="mb-1">${topic?.name}</h6>
                            <small class="text-muted">${topic?.description}</small>
                        </div>
                    </div>
                `;
            });
        }

        html += `
                            </div>
                            
                            <div class="mt-3">
                                <label class="form-label">Agregar Tema al Grupo</label>
                                <select id="topicToAdd" class="form-select mb-2">
                                    <option value="">Seleccionar tema...</option>
        `;

        store.topics.forEach(topic => {
            if (!grp.topicIds.includes(topic.id)) {
                html += `<option value="${topic.id}">${topic.name} (${topic.hours}h)</option>`;
            }
        });

        html += `
                                </select>
                                <button class="btn btn-primary w-100" onclick="addTopicToGroup(${grp.id})">
                                    ➕ Agregar Tema
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-header">ℹ️ Información del Grupo</div>
                        <div class="card-body">
                            <p><strong>Instructor:</strong><br>${inst?.name}</p>
                            <p><strong>Comunidad:</strong><br>${comm?.name}</p>
                            <p><strong>Horario:</strong><br>${grp.schedule}</p>
                            <p><strong>Participantes:</strong><br>${participants.length}</p>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">👥 Participantes</div>
                        <div class="card-body">
        `;

        participants.forEach(part => {
            html += `<div class="mb-2"><small>📌 ${part.name}<br><span class="text-muted">${part.email}</span></small></div>`;
        });

        html += `
                        </div>
                    </div>
                </div>
            </div>
        `;

        document.getElementById('groupDetailContent').innerHTML = html;
        showSection('groupdetail');
    }

    function toggleAttendance(groupId, participantId, type) {
        const grp = store.groups.find(g => g.id === groupId);
        const today = new Date().toLocaleDateString('es-MX');
        const key = `${participantId}-${today}`;

        if (!grp.attendance[key]) {
            grp.attendance[key] = { checkin: false, checkout: false };
        }

        grp.attendance[key][type] = !grp.attendance[key][type];
        openGroupDetail(groupId);
    }

    function addTopicToGroup(groupId) {
        const topicId = parseInt(document.getElementById('topicToAdd').value);
        if (topicId) {
            const grp = store.groups.find(g => g.id === groupId);
            if (!grp.topicIds.includes(topicId)) {
                grp.topicIds.push(topicId);
                openGroupDetail(groupId);
            }
        }
    }

    updateDashboard();
</script>

</body>
</html>
