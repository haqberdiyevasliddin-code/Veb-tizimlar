const API_URL = "REST.php";

const appState = {
    isAuthenticated: false,
    studentName: "",
    studentEmail: "",
    course: "Veb Tizimlari",
    currentRoute: "/login",
    searchQuery: "",
    students: []
};

const loginView = document.getElementById("spa-login-view");
const mainView = document.getElementById("spa-main-view");
const registerForm = document.getElementById("spa-register-form");
const subtitleEl = document.getElementById("spa-subtitle");
const badgeEl = document.getElementById("spa-student-badge");
const logoutLink = document.getElementById("logout-link");

const tableContainer = document.getElementById("student-table-container");
const crudForm = document.getElementById("student-crud-form");
const viewBtn = document.getElementById("view-btn");
const apiStatus = document.getElementById("api-status");
const searchInput = document.getElementById("search-input");
const typingStatus = document.getElementById("typing-status");

const editIdInput = document.getElementById("edit-id");
const nameInput = document.getElementById("student-name-input");
const scoreInput = document.getElementById("student-score-input");
const saveStudentBtn = document.getElementById("save-student-btn");
const cancelEditBtn = document.getElementById("cancel-edit-btn");

function setStatus(msg, type = "loading") {
    if (!apiStatus) return;
    apiStatus.className = `status-${type}`;
    apiStatus.innerText = msg;
}

function navigateTo(route) {
    window.location.hash = "#" + route;
}

function handleRouteChange() {
    const rawHash = window.location.hash || "#/login";
    const route = rawHash.replace(/^#/, "");

    if (!appState.isAuthenticated && route.startsWith("/app")) {
        appState.currentRoute = "/login";
        if (rawHash !== "#/login") {
            window.location.hash = "#/login";
        }
    } else {
        appState.currentRoute = route;
    }

    renderApp();
}

function renderApp() {
    if (!appState.isAuthenticated || appState.currentRoute === "/login") {
        if (loginView) loginView.style.display = "block";
        if (mainView) mainView.style.display = "none";
        if (subtitleEl) {
            subtitleEl.innerText = "SPA Kirish: Avval ma'lumotlarni kiriting va tasdiqlang";
        }
        if (logoutLink) {
            logoutLink.innerText = "Kirish";
        }
    } else {
        if (loginView) loginView.style.display = "none";
        if (mainView) mainView.style.display = "grid";
        if (subtitleEl) {
            subtitleEl.innerText = `Xush kelibsiz, ${appState.studentName} (${appState.course}) — SPA rejimi faol`;
        }
        if (badgeEl) {
            badgeEl.innerText = `Faol sessiya: ${appState.studentName} | E-pochta: ${appState.studentEmail} | Yo'nalish: ${appState.course}`;
        }
        if (logoutLink) {
            logoutLink.innerText = "Chiqish";
        }

        const sectionId = appState.currentRoute.replace("/app/", "");
        const targetSection = document.getElementById(sectionId);
        if (targetSection && sectionId !== "app") {
            targetSection.scrollIntoView({ behavior: "smooth", block: "start" });
        }
    }
}

if (registerForm) {
    registerForm.addEventListener("submit", function (event) {
        event.preventDefault();

        const nameVal = document.getElementById("spa-name").value.trim();
        const emailVal = document.getElementById("spa-email").value.trim();
        const courseVal = document.getElementById("spa-course").value;
        const genderEl = document.querySelector('input[name="spa-gender"]:checked');

        const errName = document.getElementById("err-name");
        const errEmail = document.getElementById("err-email");
        const errGender = document.getElementById("err-gender");

        let valid = true;

        if (nameVal.length < 3) {
            errName.innerText = "Ism kamida 3 ta belgidan iborat bo'lishi kerak!";
            valid = false;
        } else {
            errName.innerText = "";
        }

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(emailVal)) {
            errEmail.innerText = "To'g'ri e-pochta manzilini kiriting!";
            valid = false;
        } else {
            errEmail.innerText = "";
        }

        if (!genderEl) {
            errGender.innerText = "Jinsni tanlash majburiy!";
            valid = false;
        } else {
            errGender.innerText = "";
        }

        if (valid) {
            appState.isAuthenticated = true;
            appState.studentName = nameVal;
            appState.studentEmail = emailVal;
            appState.course = courseVal;
            navigateTo("/app/about");
            fetchStudentsGET("");
        }
    });
}

if (logoutLink) {
    logoutLink.addEventListener("click", function (event) {
        event.preventDefault();
        if (appState.isAuthenticated) {
            appState.isAuthenticated = false;
            appState.studentName = "";
            appState.studentEmail = "";
            if (registerForm) registerForm.reset();
        }
        navigateTo("/login");
    });
}

window.addEventListener("hashchange", handleRouteChange);

function resetFormToPostMode() {
    if (editIdInput) editIdInput.value = "";
    if (nameInput) nameInput.value = "";
    if (scoreInput) scoreInput.value = "";
    if (saveStudentBtn) saveStudentBtn.innerText = "Qo'shish (POST)";
    if (cancelEditBtn) cancelEditBtn.style.display = "none";
}

function startEditStudent(student) {
    if (editIdInput) editIdInput.value = student.id;
    if (nameInput) nameInput.value = student.name;
    if (scoreInput) scoreInput.value = student.score;
    if (saveStudentBtn) saveStudentBtn.innerText = `Yangilash #${student.id} (PUT)`;
    if (cancelEditBtn) cancelEditBtn.style.display = "inline-block";
    if (nameInput) nameInput.focus();
}

if (cancelEditBtn) {
    cancelEditBtn.addEventListener("click", resetFormToPostMode);
}

function createStudentRow(student, index) {
    const tr = document.createElement("tr");
    tr.dataset.id = student.id;

    const tdNum = document.createElement("td");
    tdNum.innerText = index + 1;
    tdNum.style.border = "1px solid #ddd";
    tdNum.style.padding = "6px 8px";

    const tdName = document.createElement("td");
    tdName.innerText = student.name;
    tdName.style.border = "1px solid #ddd";
    tdName.style.padding = "6px 8px";

    const tdScore = document.createElement("td");
    tdScore.innerText = student.score;
    tdScore.style.border = "1px solid #ddd";
    tdScore.style.padding = "6px 8px";

    const tdStatus = document.createElement("td");
    tdStatus.innerText = student.status;
    tdStatus.style.border = "1px solid #ddd";
    tdStatus.style.padding = "6px 8px";

    const tdActions = document.createElement("td");
    tdActions.style.border = "1px solid #ddd";
    tdActions.style.padding = "6px 8px";
    tdActions.style.whiteSpace = "nowrap";

    const editBtn = document.createElement("button");
    editBtn.type = "button";
    editBtn.innerText = "Tahrirlash (PUT)";
    editBtn.style.fontSize = "11px";
    editBtn.style.marginRight = "6px";
    editBtn.style.cursor = "pointer";
    editBtn.addEventListener("click", function () {
        startEditStudent(student);
    });

    const delBtn = document.createElement("button");
    delBtn.type = "button";
    delBtn.innerText = "O'chirish (DELETE)";
    delBtn.style.fontSize = "11px";
    delBtn.style.color = "#88080f";
    delBtn.style.cursor = "pointer";
    delBtn.addEventListener("click", function () {
        deleteStudentDELETE(student.id, tr);
    });

    tdActions.appendChild(editBtn);
    tdActions.appendChild(delBtn);

    tr.appendChild(tdNum);
    tr.appendChild(tdName);
    tr.appendChild(tdScore);
    tr.appendChild(tdStatus);
    tr.appendChild(tdActions);

    return tr;
}

function renderStudentsTable(list) {
    if (!tableContainer) return;
    tableContainer.innerHTML = "";

    const table = document.createElement("table");
    table.id = "students-table";
    table.style.width = "100%";
    table.style.borderCollapse = "collapse";
    table.style.fontSize = "12px";
    table.style.background = "#ffffff";

    const thead = document.createElement("thead");
    const trHead = document.createElement("tr");
    ["#", "F.I.SH", "Ball", "Holat", "Amallar"].forEach(function (title) {
        const th = document.createElement("th");
        th.innerText = title;
        th.style.border = "1px solid #ddd";
        th.style.padding = "8px";
        th.style.backgroundColor = "#f0f4f8";
        th.style.textAlign = "left";
        trHead.appendChild(th);
    });
    thead.appendChild(trHead);
    table.appendChild(thead);

    const tbody = document.createElement("tbody");
    tbody.id = "students-tbody";

    if (!list || list.length === 0) {
        const trEmpty = document.createElement("tr");
        const tdEmpty = document.createElement("td");
        tdEmpty.colSpan = 5;
        tdEmpty.innerText = "Talabalar ro'yxati bo'sh";
        tdEmpty.style.border = "1px solid #ddd";
        tdEmpty.style.padding = "8px";
        tdEmpty.style.textAlign = "center";
        trEmpty.appendChild(tdEmpty);
        tbody.appendChild(trEmpty);
    } else {
        list.forEach(function (student, idx) {
            tbody.appendChild(createStudentRow(student, idx));
        });
    }

    table.appendChild(tbody);
    tableContainer.appendChild(table);
}

function renumberRows() {
    const tbody = document.getElementById("students-tbody");
    if (!tbody) return;
    const rows = tbody.querySelectorAll("tr[data-id]");
    rows.forEach((row, idx) => {
        if (row.cells[0]) row.cells[0].innerText = idx + 1;
    });
}

async function fetchStudentsGET(searchText = "") {
    setStatus("Serverdan ma'lumot yuklanmoqda (GET)...", "loading");
    try {
        const url = searchText
            ? `${API_URL}?search=${encodeURIComponent(searchText)}`
            : API_URL;
        const res = await fetch(url, { method: "GET" });
        const data = await res.json();

        if (!res.ok) {
            throw new Error(`HTTP ${res.status}: ${data.error || "GET xatolik"}`);
        }

        appState.students = data.students || [];
        renderStudentsTable(appState.students);
        setStatus(`HTTP ${res.status} OK — ${data.message} (${appState.students.length} ta talaba)`, "success");
    } catch (err) {
        setStatus(`Xatolik: ${err.message}`, "error");
        console.error(err);
    }
}

async function handleCrudSubmit(event) {
    event.preventDefault();

    const idVal = editIdInput ? Number(editIdInput.value) : 0;
    const nameVal = nameInput ? nameInput.value.trim() : "";
    const scoreVal = scoreInput && scoreInput.value !== "" ? Number(scoreInput.value) : -1;

    const isUpdate = idVal > 0;
    const method = isUpdate ? "PUT" : "POST";
    const url = isUpdate ? `${API_URL}?id=${idVal}` : API_URL;
    const payload = isUpdate
        ? { id: idVal, name: nameVal, score: scoreVal }
        : { name: nameVal, score: scoreVal };

    if (saveStudentBtn) {
        saveStudentBtn.disabled = true;
        saveStudentBtn.innerText = "Yuborilmoqda...";
    }
    setStatus(`So'rov yuborilmoqda (${method})...`, "loading");

    try {
        const res = await fetch(url, {
            method: method,
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(payload)
        });
        const result = await res.json();

        if (!res.ok) {
            throw new Error(`HTTP ${res.status} — ${result.error || "Server xatoligi"}`);
        }

        appState.students = result.students || [];

        if (!isUpdate && result.student) {
            const tbody = document.getElementById("students-tbody");
            if (tbody) {
                const emptyRow = tbody.querySelector("tr:not([data-id])");
                if (emptyRow) emptyRow.remove();
                const newRow = createStudentRow(result.student, tbody.querySelectorAll("tr[data-id]").length);
                tbody.appendChild(newRow);
            } else {
                renderStudentsTable(appState.students);
            }
        } else {
            renderStudentsTable(appState.students);
        }

        resetFormToPostMode();
        setStatus(`HTTP ${res.status} — ${result.message}`, "success");
    } catch (err) {
        setStatus(`Xatolik: ${err.message}`, "error");
        console.error(err);
    } finally {
        if (saveStudentBtn) {
            saveStudentBtn.disabled = false;
            saveStudentBtn.innerText = editIdInput && Number(editIdInput.value) > 0
                ? `Yangilash #${editIdInput.value} (PUT)`
                : "Qo'shish (POST)";
        }
    }
}

async function deleteStudentDELETE(id, rowElement) {
    setStatus(`O'chirish so'rovi yuborilmoqda (DELETE id=${id})...`, "loading");
    try {
        const res = await fetch(`${API_URL}?id=${id}`, {
            method: "DELETE"
        });
        const result = await res.json();

        if (!res.ok) {
            throw new Error(`HTTP ${res.status} — ${result.error || "O'chirishda xatolik"}`);
        }

        appState.students = result.students || [];
        if (rowElement) {
            rowElement.remove();
            renumberRows();
            if (appState.students.length === 0) {
                renderStudentsTable([]);
            }
        } else {
            renderStudentsTable(appState.students);
        }

        if (editIdInput && Number(editIdInput.value) === id) {
            resetFormToPostMode();
        }
        setStatus(`HTTP ${res.status} OK — ${result.message}`, "success");
    } catch (err) {
        setStatus(`Xatolik: ${err.message}`, "error");
        console.error(err);
    }
}

if (crudForm) {
    crudForm.addEventListener("submit", handleCrudSubmit);
}

if (viewBtn) {
    viewBtn.addEventListener("click", function () {
        const q = searchInput ? searchInput.value.trim() : "";
        fetchStudentsGET(q);
    });
}

if (searchInput) {
    searchInput.addEventListener("input", function (event) {
        appState.searchQuery = event.target.value.trim();
        fetchStudentsGET(appState.searchQuery);
    });

    searchInput.addEventListener("keyup", function () {
        if (!typingStatus) return;
        if (searchInput.value.trim() !== "") {
            typingStatus.innerText = "Qidirilmoqda...";
            setTimeout(function () {
                typingStatus.innerText = "";
            }, 800);
        } else {
            typingStatus.innerText = "";
        }
    });
}

handleRouteChange();