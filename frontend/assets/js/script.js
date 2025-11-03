/* =========================================================
   =============== CONFIRM MODAL ===========================
   ========================================================= */

// Mở modal xác nhận
function openConfirmModal(id, type) {
      const modal = document.getElementById("confirmModal");
      modal.style.display = "flex";
      modal.setAttribute("data-id", id);
      modal.setAttribute("data-type", type);
    
      const msg = modal.querySelector("p");
      if (type === "reminder") {
        msg.textContent = "Bạn có chắc chắn muốn xóa nhắc nhở này không?";
      } else if (type === "category") {
        msg.textContent = "Bạn có chắc chắn muốn xóa danh mục này không?";
      }
    }
    
    // Đóng modal xác nhận
    function closeConfirmModal() {
      const modal = document.getElementById("confirmModal");
      modal.style.display = "none";
      modal.removeAttribute("data-id");
      modal.removeAttribute("data-type");
    }
    
    // Load confirm modal từ file HTML riêng
    function loadConfirmModal() {
      fetch("components/confirm_modal.html")
        .then(res => res.text())
        .then(html => {
          document.body.insertAdjacentHTML("beforeend", html);
    
          const modal = document.getElementById("confirmModal");
          const btnYes = document.getElementById("confirmYes");
          const btnNo = document.getElementById("confirmNo");
    
          // Nút Hủy
          btnNo.addEventListener("click", closeConfirmModal);
    
          // Nút Đồng ý (Xóa)
          btnYes.addEventListener("click", () => {
            const id = modal.getAttribute("data-id");
            const type = modal.getAttribute("data-type");
    
            let url = "";
            if (type === "reminder") url = "../backend/api/reminders/delete.php";
            if (type === "category") url = "../backend/api/categories/delete.php";
    
            fetch(url, {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              credentials: "include",
              body: JSON.stringify({ id })
            })
              .then(res => res.json())
              .then(data => {
                showMessage(data.message, data.success ? "success" : "error");
    
                // Reload lại dữ liệu khi xóa thành công
                if (data.success) {
                  if (type === "reminder") loadReminders();
                  if (type === "category") loadCategories();
                }
    
                closeConfirmModal();
              })
              .catch(err => {
                showMessage("Lỗi: " + err, "error");
                closeConfirmModal();
              });
          });
        })
        .catch(err => console.error("Error load modal:", err));
    }
    window.addEventListener("DOMContentLoaded", loadConfirmModal);
    
    
    /* =========================================================
       =============== HÀM THÔNG BÁO CHUNG ======================
       ========================================================= */
    
    function showMessage(text, type = "success") {
      let msg = document.getElementById("message");
    
      // Nếu chưa có thì tạo mới
      if (!msg) {
        msg = document.createElement("div");
        msg.id = "message";
        msg.className = "message";
        document.body.appendChild(msg);
      }
    
      msg.innerText = text;
      msg.className = "message " + type;
      msg.style.display = "block";
    
      // Ẩn sau 3 giây
      setTimeout(() => {
        msg.style.display = "none";
      }, 3000);
    }
    
    
    /* =========================================================
       =============== AUTH (LOGIN / REGISTER / LOGOUT) =========
       ========================================================= */
    
    // Đăng nhập
    const loginForm = document.getElementById("loginForm");
    if (loginForm) {
      loginForm.addEventListener("submit", e => {
        e.preventDefault();
        const username = document.getElementById("username").value.trim();
        const password = document.getElementById("password").value.trim();
    
        fetch("../backend/api/auth/login.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          credentials: "include",
          body: JSON.stringify({ username, password })
        })
          .then(res => res.json())
          .then(data => {
            showMessage(data.message, data.success ? "success" : "error");
            if (data.success) setTimeout(() => window.location.href = "index.html", 1000);
          })
          .catch(() => showMessage("Không thể kết nối tới server!", "error"));
      });
    }
    
    // Đăng ký
    const registerForm = document.getElementById("registerForm");
    if (registerForm) {
      registerForm.addEventListener("submit", e => {
        e.preventDefault();
        const username = document.getElementById("username").value.trim();
        const email = document.getElementById("email").value.trim();
        const password = document.getElementById("password").value.trim();
        const confirmPassword = document.getElementById("confirmPassword").value.trim();
    
        fetch("../backend/api/auth/register.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          credentials: "include",
          body: JSON.stringify({ username, email, password, confirmPassword })
        })
          .then(res => res.json())
          .then(data => {
            showMessage(data.message, data.success ? "success" : "error");
            if (data.success) setTimeout(() => window.location.href = "login.html", 1000);
          })
          .catch(() => showMessage("Có lỗi xảy ra, vui lòng thử lại!", "error"));
      });
    }
    
    // Đăng xuất
    function logout() {
      fetch("../backend/api/auth/logout.php", { credentials: "include" })
        .then(res => res.json())  
        .then(data => {
          showMessage(data.message, data.success ? "success" : "error");
          if (data.success) setTimeout(() => window.location.href = "login.html", 1000);
        })
        .catch(() => showMessage("Không thể kết nối tới server!", "error"));
    }
    
    // Kiểm tra đăng nhập
    function checkAuth() {
      fetch("../backend/api/auth/profile.php", { credentials: "include" })
        .then(res => res.json())
        .then(data => {
          if (!data.success) {
            window.location.href = "login.html";
          } else {
            const welcome = document.getElementById("welcome");
            if (welcome) welcome.innerHTML = `Xin chào, <b>${data.data.username}</b>!`;
          }
        })
        .catch(() => window.location.href = "login.html");
    }
    
    
    /* =========================================================
       =============== CATEGORIES ===============================
       ========================================================= */
    

       let categoriesData = [];
       let currentCategoryPage = 1;
       const categoriesPerPage = 5;
       
       function loadCategories() {
         fetch("../backend/api/categories/list.php", { credentials: "include" })
           .then(res => res.json())
           .then(json => {
             if (!json.success) return showMessage(json.message, "error");
       
             categoriesData = json.data || [];
             currentCategoryPage = 1;
             renderCategoryPage(currentCategoryPage);
           })
           .catch(() => showMessage("Không thể tải danh mục", "error"));
       }
       
       function renderCategoryPage(page = 1) {
         const tbody = document.querySelector("#categoryTable tbody");
         const pagination = document.getElementById("categoryPagination");
       
         if (!tbody) return;
         tbody.innerHTML = "";
         pagination.innerHTML = "";
       
         // ✅ Tính tổng số trang tự động theo dữ liệu
         const totalPages = Math.max(1, Math.ceil(categoriesData.length / categoriesPerPage));
       
         // ✅ Cắt dữ liệu cho trang hiện tại
         const start = (page - 1) * categoriesPerPage;
         const end = start + categoriesPerPage;
         const pageData = categoriesData.slice(start, end);
       
         // ✅ Hiển thị dữ liệu (hoặc dòng trống nếu không có)
         if (pageData.length === 0) {
           tbody.innerHTML = `<tr><td colspan="2" style="text-align:center;">Không có danh mục ở trang này</td></tr>`;
         } else {
           tbody.innerHTML = pageData.map(cat => `
             <tr>
               <td>${cat.name}</td>
               <td>
                 <button type="button" class="btn-action edit" 
                   onclick="editCategory(${cat.id}, '${cat.name.replace(/'/g, "\\'").replace(/"/g, "&quot;")}')">
                    ✏ 
                 </button>
                 <button type="button" class="btn-action delete"
                   onclick="openConfirmModal(${cat.id}, 'category')">
                   🗑 
                 </button>
               </td>
             </tr>
           `).join("");
         }
       
         // ✅ Tạo phân trang động
         if (pagination) {
           // Hàm tạo nút
           const createButton = (text, targetPage, disabled = false, active = false) => {
             const btn = document.createElement("button");
             btn.textContent = text;
             btn.disabled = disabled;
             btn.classList.add("page-btn");
             if (active) btn.classList.add("active-page");
             btn.addEventListener("click", () => {
               currentCategoryPage = targetPage;
               renderCategoryPage(currentCategoryPage);
             });
             pagination.appendChild(btn);
           };
       
           // Nút "<"
           createButton("<", page - 1, page === 1);
       
           // Tối đa hiển thị 5 số liền nhau
           const maxVisible = 5;
           let startPage = Math.max(1, page - Math.floor(maxVisible / 2));
           let endPage = Math.min(totalPages, startPage + maxVisible - 1);
       
           if (endPage - startPage < maxVisible - 1)
             startPage = Math.max(1, endPage - maxVisible + 1);
       
           // Nếu không phải từ 1 → thêm "..."
           if (startPage > 1) {
             createButton(1, 1);
             if (startPage > 2) {
               const dots = document.createElement("span");
               dots.textContent = "...";
               dots.classList.add("dots");
               pagination.appendChild(dots);
             }
           }
       
           // Nút số
           for (let i = startPage; i <= endPage; i++) {
             createButton(i, i, false, i === page);
           }
       
           // Nếu chưa tới cuối → thêm "..." và trang cuối
           if (endPage < totalPages) {
             if (endPage < totalPages - 1) {
               const dots = document.createElement("span");
               dots.textContent = "...";
               dots.classList.add("dots");
               pagination.appendChild(dots);
             }
             createButton(totalPages, totalPages);
           }
       
           // Nút ">"
           createButton(">", page + 1, page === totalPages);
         }
       }
       
      
    
    // Load danh mục cho select option
    function loadCategoryOptions(selectedId = null) {
      fetch("../backend/api/categories/list.php", { credentials: "include" })
        .then(res => res.json())
        .then(json => {
          const select = document.getElementById("category");
          if (!select) return;
    
          select.innerHTML = `<option value="">-- Chọn danh mục --</option>`;
          (json.data || []).forEach(cat => {
            const selected = (selectedId && selectedId == cat.id) ? "selected" : "";
            select.innerHTML += `<option value="${cat.id}" ${selected}>${cat.name}</option>`;
          });
        });
    }
    loadCategoryOptions();
    
    // Thêm danh mục
    function addCategory() {
      const name = document.getElementById("categoryName").value;
      fetch("../backend/api/categories/add.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "include",
        body: JSON.stringify({ name })
      })
        .then(res => res.json())
        .then(data => {
          showMessage(data.message, data.success ? "success" : "error");
          if (data.success) loadCategories();
        });
    }
    
    // Sửa danh mục
    function editCategory(id, oldName) {
      const modal = document.getElementById("editModal");
      const input = document.getElementById("editCategoryName");
      const btnSave = document.getElementById("editSave");
      const btnCancel = document.getElementById("editCancel");
    
      input.value = oldName;
      modal.setAttribute("data-id", id);
      modal.style.display = "block";
    
      // Gỡ event cũ để tránh gắn nhiều lần
      if (btnCancel._cancelHandler) btnCancel.removeEventListener("click", btnCancel._cancelHandler);
      if (btnSave._saveHandler) btnSave.removeEventListener("click", btnSave._saveHandler);
    
      // Cancel
      const cancelHandler = () => modal.style.display = "none";
      btnCancel.addEventListener("click", cancelHandler);
      btnCancel._cancelHandler = cancelHandler;
    
      // Save
      const saveHandler = async () => {
        const newName = input.value.trim();
        if (!newName) return showMessage("Tên danh mục không được để trống", "error");
    
        try {
          const res = await fetch("../backend/api/categories/edit.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            credentials: "include",
            body: JSON.stringify({ id, name: newName })
          });
    
          if (!res.ok) throw new Error("Lỗi mạng");
    
          const data = await res.json();
          showMessage(data.message, data.success ? "success" : "error");
    
          if (data.success) {
            loadCategories();
            modal.style.display = "none";
          }
        } catch (err) {
          showMessage("Lỗi server: " + err, "error");
        }
      };
      btnSave.addEventListener("click", saveHandler);
      btnSave._saveHandler = saveHandler;
    }
    
    
    /* =========================================================
       =============== REMINDERS ================================
       ========================================================= */
    

       let remindersData = [];
let currentPage = 1;
const itemsPerPage = 5;

function loadReminders() {
  fetch("../backend/api/reminders/list.php", { credentials: "include" })
    .then(res => res.json())
    .then(data => {
      if (!data.success) return showMessage(data.message, "error");
      remindersData = data.data || [];
      currentPage = 1;
      renderRemindersPage(currentPage);
    })
    .catch(err => showMessage("Lỗi tải dữ liệu: " + err, "error"));
}

function renderRemindersPage(page = 1) {
  const tbody = document.querySelector("#reminderTable tbody");
  const pagination = document.getElementById("reminderPagination");

  if (!tbody) return;
  tbody.innerHTML = "";

  // ✅ Tính phạm vi dữ liệu
  const start = (page - 1) * itemsPerPage;
  const end = start + itemsPerPage;
  const pageData = remindersData.slice(start, end);

  // ✅ Hiển thị dữ liệu
  if (pageData.length === 0) {
    tbody.innerHTML = `<tr><td colspan="7" style="text-align:center;">Không có nhắc nhở ở trang này</td></tr>`;
  } else {
    tbody.innerHTML = pageData.map(r => {
      let priorityClass = "";
      if (r.priority === "Thấp") priorityClass = "priority-low";
      else if (r.priority === "Trung bình") priorityClass = "priority-medium";
      else if (r.priority === "Cao") priorityClass = "priority-high";

      return `
        <tr>
          <td>${r.title}</td>
          <td>${r.content || ""}</td>
          <td>${r.category_name || ""}</td>
          <td class="${priorityClass}">${r.priority || ""}</td>
          <td>${formatDate(r.due_date)}</td>
          <td>${r.status === "completed" || r.status == 1 ? "✅ Hoàn thành" : "⏳ Chưa xong"}</td>
          <td class="actions">
            <button class="btn-action complete" onclick="markComplete(${r.id})">✔</button>
            <a class="btn-action edit" href="edit.html?id=${r.id}">✏</a>
            <button class="btn-action delete" onclick="openConfirmModal(${r.id}, 'reminder')">🗑</button>
          </td>
        </tr>`;
    }).join("");
  }

  // ✅ Tính tổng số trang (tự động)
  const totalPages = Math.ceil(remindersData.length / itemsPerPage);

  if (pagination) {
    pagination.innerHTML = "";

    // Hàm tạo nút
    const createButton = (text, targetPage, disabled = false, active = false) => {
      const btn = document.createElement("button");
      btn.textContent = text;
      btn.disabled = disabled;
      btn.classList.add("page-btn");
      if (active) btn.classList.add("active-page");
      btn.addEventListener("click", () => {
        currentPage = targetPage;
        renderRemindersPage(currentPage);
      });
      pagination.appendChild(btn);
    };

    // Nút "<"
    createButton("<", page - 1, page === 1);

    // Hiển thị tối đa 5 số liền nhau
    const maxVisible = 5;
    let startPage = Math.max(1, page - Math.floor(maxVisible / 2));
    let endPage = Math.min(totalPages, startPage + maxVisible - 1);

    if (endPage - startPage < maxVisible - 1)
      startPage = Math.max(1, endPage - maxVisible + 1);

    // Nếu không bắt đầu từ 1 → thêm "..."
    if (startPage > 1) {
      createButton(1, 1);
      if (startPage > 2) {
        const dots = document.createElement("span");
        dots.textContent = "...";
        dots.classList.add("dots");
        pagination.appendChild(dots);
      }
    }

    // Nút số
    for (let i = startPage; i <= endPage; i++) {
      createButton(i, i, false, i === page);
    }

    // Nếu chưa tới trang cuối → thêm "..." và trang cuối
    if (endPage < totalPages) {
      if (endPage < totalPages - 1) {
        const dots = document.createElement("span");
        dots.textContent = "...";
        dots.classList.add("dots");
        pagination.appendChild(dots);
      }
      createButton(totalPages, totalPages);
    }

    // Nút ">"
    createButton(">", page + 1, page === totalPages);
  }
}

       

    
    // 2. Thêm nhắc nhở
    const addForm = document.getElementById("addForm");
    if (addForm) {
      addForm.addEventListener("submit", e => {
        e.preventDefault();
        const payload = {
          title: document.getElementById("title").value.trim(),
          content: document.getElementById("content").value.trim(),
          due_date: document.getElementById("due_date").value,
          category_id: document.getElementById("category").value,
          priority: document.getElementById("priority").value
        };
    
        fetch("../backend/api/reminders/add.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          credentials: "include",
          body: JSON.stringify(payload)
        })
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              sessionStorage.setItem("message", data.message);
              sessionStorage.setItem("messageType", "success");
              window.location.href = "index.html";
            } else {
              showMessage(data.message, "error");
            }
          })
          .catch(err => showMessage("Lỗi thêm: " + err, "error"));
      });
    }
    
    // 3. Sửa nhắc nhở
    const editForm = document.getElementById("editForm");
    if (editForm) {
      const params = new URLSearchParams(window.location.search);
      const id = params.get("id");
      if (!id) window.location.href = "index.html";
    
      // Load dữ liệu vào form
      fetch("../backend/api/reminders/list.php", { credentials: "include" })
        .then(res => res.json())
        .then(data => {
          if (!data.success) return window.location.href = "index.html";
    
          const reminder = data.data.find(r => r.id == id);
          if (!reminder) return window.location.href = "index.html";
    
          document.getElementById("reminderId").value = reminder.id;
          document.getElementById("title").value = reminder.title;
          document.getElementById("content").value = reminder.content || "";
          document.getElementById("due_date").value = reminder.due_date || "";
          if (document.getElementById("category")) document.getElementById("category").value = reminder.category_id || "";
          if (document.getElementById("priority")) document.getElementById("priority").value = reminder.priority || "";
        });
    
      // Submit sửa
      editForm.addEventListener("submit", e => {
        e.preventDefault();
        const payload = {
          id: document.getElementById("reminderId").value,
          title: document.getElementById("title").value.trim(),
          content: document.getElementById("content").value.trim(),
          due_date: document.getElementById("due_date").value,
          category_id: document.getElementById("category").value,
          priority: document.getElementById("priority").value
        };
    
        fetch("../backend/api/reminders/edit.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          credentials: "include",
          body: JSON.stringify(payload)
        })
          .then(res => res.json())
          .then(data => {
            if (data.success) {
              sessionStorage.setItem("message", data.message);
              sessionStorage.setItem("messageType", "success");
              window.location.href = "index.html";
            } else {
              showMessage(data.message, "error");
            }
          })
          .catch(err => showMessage("Lỗi sửa: " + err, "error"));
      });
    }
    
    // 4. Đánh dấu hoàn thành
    function markComplete(id) {
      fetch("../backend/api/reminders/complete.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "include",
        body: JSON.stringify({ id })
      })
        .then(res => res.json())
        .then(data => {
          showMessage(data.message, data.success ? "success" : "error");
          if (data.success) loadReminders();
        })
        .catch(err => showMessage("Lỗi cập nhật: " + err, "error"));
    }
    
    
    /* =========================================================
       =============== TIỆN ÍCH ================================
       ========================================================= */
    
    // Format ngày dd-mm-yyyy
    function formatDate(dateStr) {
      if (!dateStr) return "";
      const d = new Date(dateStr);
      const day = String(d.getDate()).padStart(2, "0");
      const month = String(d.getMonth() + 1).padStart(2, "0");
      const year = d.getFullYear();
      return `${day}-${month}-${year}`;
    }
    
    // Hiển thị thông báo lưu trong sessionStorage sau khi redirect
    window.addEventListener("DOMContentLoaded", () => {
      const msg = sessionStorage.getItem("message");
      const type = sessionStorage.getItem("messageType");
    
      if (msg) {
        showMessage(msg, type || "success");
        sessionStorage.clear();
      }
    
      // Load dữ liệu khi vào trang
      loadCategories();
      loadReminders();
    });
    
/* =========================================================
   =============== KHỐI LỌC & TÌM KIẾM (ĐÃ SỬA CHO PHÂN TRANG) ===============
   ========================================================= */

// --- 1. Lấy các phần tử điều khiển (Giữ nguyên) ---
const globalSearchInput = document.getElementById("globalSearchInput");
const globalSearchButton = document.getElementById("globalSearchButton");
const filterTableBody = document.querySelector("#reminderTable tbody");

/**
 * Hàm 1: Gọi API read.php để lấy dữ liệu ĐÃ LỌC (ĐÃ SỬA LỖI)
 */
async function fetchGlobalSearch() {
  if (!globalSearchInput || !globalSearchButton || !filterTableBody) {
    return;
  }
  const query = globalSearchInput.value;
  const url = `../backend/api/reminders/read.php?q=${encodeURIComponent(query)}`;

  try {
    const res = await fetch(url, { credentials: "include" });

    // --- SỬA LỖI BẮT ĐẦU TỪ ĐÂY ---

    // Luôn đọc JSON, bất kể res.ok hay không (vì PHP của bạn luôn trả JSON)
    const responseData = await res.json();

    // 1. Kiểm tra lỗi HTTP (như 401, 500)
    if (!res.ok) {
      // Dùng 'responseData.message' từ hàm responseJSON
      throw new Error(responseData.message || `Lỗi HTTP ${res.status}`);
    }

    // 2. Kiểm tra lỗi logic (success: false)
    if (!responseData.success) {
      throw new Error(responseData.message || "Server báo lỗi không rõ lý do");
    }

    // 3. THÀNH CÔNG: Truyền mảng 'responseData.data' vào hàm hiển thị
    // Đây là mảng [ ... ] thực sự
    displayFilteredReminders(responseData.data);

    // --- KẾT THÚC SỬA LỖI ---
    
  } catch (err) {
    // Lỗi sẽ được hiển thị rõ ràng
    console.error("Lỗi tìm kiếm:", err.message);
    filterTableBody.innerHTML = `<tr><td colspan="7">${err.message}</td></tr>`;
  }
}

/**
 * Hàm 2: Hiển thị mảng dữ liệu lọc lên bảng
 * (Hàm này GIỮ NGUYÊN, không thay đổi, nó đã đúng)
 */
function displayFilteredReminders(reminders) {
  if (!filterTableBody) return;
  filterTableBody.innerHTML = "";

  if (reminders.length === 0) {
    filterTableBody.innerHTML =
      '<tr><td colspan="7">Không tìm thấy nhắc nhở nào.</td></tr>';
    return;
  }

  reminders.forEach((r) => {
    let priorityClass = "";
    if (r.priority === "Thấp") priorityClass = "priority-low";
    else if (r.priority === "Trung bình") priorityClass = "priority-medium";
    else if (r.priority === "Cao") priorityClass = "priority-high";

    // 'category_name' lấy từ JOIN trong read.php
    const categoryDisplay = r.category_name || "";
    // 'status' lấy từ file read.php của bạn
    const statusDisplay =
      r.status === "completed" || r.status == 1
        ? "✅ Hoàn thành"
        : "⏳ Chưa xong";

    // Tái sử dụng hàm 'formatDate' đã có trong file JS của bạn
    const formattedDate =
      typeof formatDate === "function" ? formatDate(r.due_date) : r.due_date;

    filterTableBody.innerHTML += `
      <tr>
        <td>${r.title}</td>
        <td>${r.content || ""}</td>
        <td>${categoryDisplay}</td>
        <td class="${priorityClass}">${r.priority || ""}</td>
        <td>${formattedDate}</td>
        <td>${statusDisplay}</td>
        <td class="actions">
          <button class="btn-action complete" onclick="markComplete(${r.id})">✔</button>
          <a class="btn-action edit" href="edit.html?id=${r.id}">✏</a>
          <button class="btn-action delete" onclick="openConfirmModal(${r.id}, 'reminder')">🗑</button>
        </td>
      </tr>`;
  });
}

// --- 2. Gán sự kiện (Đã cập nhật) ---
document.addEventListener("DOMContentLoaded", () => {
  // Gán sự kiện click cho nút
  if (globalSearchButton) {
    globalSearchButton.addEventListener("click", fetchGlobalSearch);
  }

  // Xử lý ô tìm kiếm
  if (globalSearchInput) {
    // Kích hoạt tìm kiếm khi nhấn "Enter"
    globalSearchInput.addEventListener("keyup", (event) => {
      if (event.key === "Enter") {
        fetchGlobalSearch();
      }
    });

    // MỚI: Tự động tải lại danh sách gốc khi xóa hết nội dung
    globalSearchInput.addEventListener("input", () => {
  if (globalSearchInput.value.trim() === "") {
    loadReminders(); // Gọi lại danh sách gốc có phân trang
  }
});

  }
});

    /* =========================================================
       ================= PROFILE & ACCOUNT =====================
       ========================================================= */
    
    // Load thông tin profile
    function loadProfile() {
      fetch("../backend/api/auth/profile.php", { credentials: "include" })
        .then(res => {
          if (res.status === 401) {
          if (!window.location.pathname.endsWith("login.html") &&
              !window.location.pathname.endsWith("register.html")) {
                window.location.href = "login.html";
              }
            return null;
          }
    
          if (!res.ok) throw new Error(`HTTP error! status: ${res.status}`);
          return res.json().catch(() => {
            throw new Error("Response không phải JSON");
          });
        })
        .then(data => {
          if (!data) return; // chưa login => đã xử lý ở trên
          if (!data.success) {
            // lỗi khác
            if (!window.location.pathname.endsWith("login.html")) {
              window.location.href = "login.html";
            }
          } else {
            // Hiển thị thông tin user
            const usernameEl = document.getElementById("username");
            const emailEl = document.getElementById("email");
            if (usernameEl) usernameEl.textContent = data.data.username || "";
            if (emailEl) emailEl.textContent = data.data.email || "";
          }
        })
        .catch(err => {
          console.warn("[Profile] Fetch error:", err);
          const msgEl = document.getElementById("email-msg") || document.getElementById("pass-msg");
          if (msgEl) {
            msgEl.textContent = "Không thể kết nối server";
            msgEl.className = "error";
          }
        });
    }
    
    
    window.addEventListener("DOMContentLoaded", loadProfile);
    
    
    // Cập nhật email
    function updateEmail() {
      const emailInput = document.getElementById("new-email").value.trim();
      const msg = document.getElementById("email-msg");
    
      if (!emailInput) {
        msg.textContent = "Email không được để trống";
        msg.className = "error";
        return;
      }
    
      fetch("../backend/api/auth/update_email.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "include",
        body: JSON.stringify({ email: emailInput })
      })
      .then(res => res.json())
      .then(data => {
        msg.textContent = data.message;
        msg.className = data.success ? "success" : "error";
        if (data.success) {
          document.getElementById("email").textContent = emailInput;
          document.getElementById("new-email").value = "";
        }
      })
      .catch(err => {
        console.error("[Email] Fetch error:", err);
        msg.textContent = "Lỗi kết nối server";
        msg.className = "error";
      });
    }
    
    // Đổi mật khẩu
    function changePassword() {
      const oldPass = document.getElementById("old-password").value;
      const newPass = document.getElementById("new-password").value;
      const confirmPass = document.getElementById("confirm-password").value;
      const msg = document.getElementById("pass-msg");
    
      if (!oldPass || !newPass || !confirmPass) {
        msg.textContent = "Các trường mật khẩu không được để trống";
        msg.className = "error";
        return;
      }
      if (newPass !== confirmPass) {
        msg.textContent = "Mật khẩu mới không khớp";
        msg.className = "error";
        return;
      }
    
      fetch("../backend/api/auth/change_password.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        credentials: "include",
        body: JSON.stringify({ old_password: oldPass, new_password: newPass, confirm_password: confirmPass })
      })
      .then(res => res.json())
      .then(data => {
        msg.textContent = data.message;
        msg.className = data.success ? "success" : "error";
        if (data.success) {
          document.getElementById("old-password").value = "";
          document.getElementById("new-password").value = "";
          document.getElementById("confirm-password").value = "";
        }
      })
      .catch(err => {
        console.error("[Password] Fetch error:", err);
        msg.textContent = "Lỗi kết nối server";
        msg.className = "error";
      });
    }
    
    // Khởi chạy khi DOM sẵn sàng
    window.addEventListener("DOMContentLoaded", loadProfile);
    // Lịch để coi
    document.addEventListener("DOMContentLoaded", function () {
      const calendarEl = document.getElementById("calendar");
      if (calendarEl) {
        const calendar = new FullCalendar.Calendar(calendarEl, {
          initialView: "dayGridMonth",
          locale: "vi", // tiếng Việt
          selectable: true,
          dateClick: function(info) {
            // khi click vào ngày => lọc reminder trong bảng
            filterRemindersByDate(info.dateStr);
          }
        });
        calendar.render();
      }
    });
    
    // Hàm lọc reminders theo ngày
    function filterRemindersByDate(dateStr) {
      const rows = document.querySelectorAll("#reminderTable tbody tr");
      rows.forEach(row => {
        const dueDateCell = row.cells[4]; // cột ngày hết hạn
        if (!dueDateCell) return;
        const rowDate = dueDateCell.innerText.split(" ")[0]; // yyyy-mm-dd
        row.style.display = rowDate === dateStr ? "" : "none";
      });
    }



    
    function loadCalendarReminders() {
      fetch("../backend/api/reminders/list.php", { credentials: "include" })
        .then(res => res.json())
        .then(data => {
          if (!data.success) return;
    
          // Gom nhóm theo ngày để tránh hiển thị nhiều dòng
          const grouped = {};
          (data.data || []).forEach(r => {
            const date = r.due_date.split(" ")[0]; // chỉ lấy yyyy-mm-dd
            if (!grouped[date]) {
              grouped[date] = {
                title: "Hạn chót",   // luôn hiển thị hạn chót
                start: date,
                textColor: "#000000",
                color:
                
                  r.priority === "Cao" ? "#e74c3c" :
                  r.priority === "Trung bình" ? "#f1c40f" :
                  "#2ecc71"
              };
            }
          });
    
          const events = Object.values(grouped);
    
          const calendarEl = document.getElementById("calendar");
          if (!calendarEl) {
            console.error("Không tìm thấy #calendar trong HTML");
            return;
          }
    
          calendarEl.innerHTML = "";
    
          const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: "dayGridMonth",
            locale: "vi",
            firstDay: 1,
            events: events,
            eventDidMount: function(info) {
              // Chỉ hiển thị 1 dòng duy nhất, nếu dài thì "..."
              info.el.style.whiteSpace = "nowrap";
              info.el.style.overflow = "hidden";
              info.el.style.textOverflow = "ellipsis";
            }
          });
    
          calendar.render();
        })
        .catch(err => console.error("Lỗi load calendar:", err));
    }
    
    document.addEventListener("DOMContentLoaded", () => {
      loadCalendarReminders();
    });
    
    