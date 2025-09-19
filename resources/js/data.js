import { request } from "./utils";
import { addEvent, disabled } from "./function";

addEvent("#get-in-touch-form", "submit", (e) => {
  e.preventDefault();
  disabled("#get-in-touch-btn", "disabled");

  request("./app/Jobs/process_get_in_touch_message.php", () => {
    e.target.reset();
  }, new FormData(e.target), "create", "#get-in-touch-btn");
})

addEvent("#register-form", "submit", (e) => {
  e.preventDefault();
  disabled("#register-btn", "disabled");

  request("./app/Jobs/process_account_register.php", () => {
    e.target.reset();
  }, new FormData(e.target), "create", "#register-btn");
})

addEvent("#login-form", "submit", (e) => {
  e.preventDefault();
  disabled("#login-btn", "disabled");

  request("./app/Jobs/process_account_login.php", () => {
    e.target.reset();
  }, new FormData(e.target), "auth", "#login-btn");
})

addEvent("#customer-order-form", "submit", (e) => {
  e.preventDefault();
  disabled("#customer-order-btn", "disabled");

  request("./app/Jobs/process_customer_order.php", () => {
    e.target.reset();
  }, new FormData(e.target), "create", "#customer-order-btn");
})

addEvent("#admin-create-order-form", "submit", (e) => {
  e.preventDefault();
  disabled("#admin-create-order-btn", "disabled");

  request(SYSTEM_URL + "app/Jobs/process_new_order_create.php", () => {
    e.target.reset();
  }, new FormData(e.target), "create", "#admin-create-order-btn");
})

addEvent("#update-order-form", "submit", (e) => {
  e.preventDefault();
  disabled("#update-order-btn", "disabled");

  request("../app/Jobs/process_order_update.php", () => {}, 
  new FormData(e.target), "update", "#update-order-btn");
})

addEvent("#update-customer-order-form", "submit", (e) => {
  e.preventDefault();
  disabled("#update-customer-order-btn", "disabled");

  request("../app/Jobs/process_customer_order_update.php", () => {
    setTimeout(() => {
      location.reload();
    }, 1300);
  }, new FormData(e.target), "update", "#update-customer-order-btn");
})

addEvent("#payment-form", "submit", (e) => {
  e.preventDefault();
  disabled("#payment-btn", "disabled");

  request("../app/Jobs/process_user_payment.php", () => {
    e.target.reset();
  }, new FormData(e.target), "create", "#payment-btn");
})

addEvent("#amount-form", "submit", (e) => {
  e.preventDefault();
  disabled("#amount-btn", "disabled");

  request("../app/Jobs/process_order_amount_set.php", () => {
    setTimeout(() => {
      location.reload()
    }, 1300);
  }, new FormData(e.target), "create", "#amount-btn");
})

addEvent("#update-order-status-form", "submit", (e) => {
  e.preventDefault();
  disabled("#update-order-status-btn", "disabled");

  request("../app/Jobs/process_order_status_update.php", () => {
    setTimeout(() => {
      location.reload()
    }, 1300);
  }, new FormData(e.target), "create", "#update-order-status-btn");
})

addEvent(".confirm-btn", "click", (e) => {
  e.preventDefault();
  disabled(".confirm-btn", "disabled");

  request("../app/Jobs/process_order_confirmation.php", () => {
    setTimeout(() => {
      location.reload();
    }, 1300);
  }, "order_id=" + e.target.dataset.id, "create", ".confirm-btn", { "Content-Type": "application/x-www-form-urlencoded" });
})

addEvent("#declined-btn", "click", (e) => {
  disabled("#declined-btn", "disabled");

  request("../app/Jobs/process_order_decline.php", () => {
    setTimeout(() => {
      location.reload();
    }, 1300);
  }, "order_id=" + e.target.dataset.id, "create", "#declined-btn", { "Content-Type": "application/x-www-form-urlencoded" });
})

addEvent(".block-btn", "click", (e) => {
  e.preventDefault();
  disabled(".block-btn", "disabled");

  request(SYSTEM_URL + "app/Jobs/process_account_status_update.php", () => {
    setTimeout(() => {
      location.reload();
    }, 1300);
  }, "account_id=" + e.target.dataset.id, "update", ".block-btn", { "Content-Type": "application/x-www-form-urlencoded" });
})

addEvent(".unblock-btn", "click", (e) => {
  e.preventDefault();
  disabled(".unblock-btn", "disabled");

  request(SYSTEM_URL + "app/Jobs/process_account_status_update.php", () => {
    setTimeout(() => {
      location.reload();
    }, 1300);
  }, "account_id=" + e.target.dataset.id, "update", ".unblock-btn", { "Content-Type": "application/x-www-form-urlencoded" });
})

addEvent("#customer-notification", "click", () => {
  request(SYSTEM_URL + "app/Jobs/process_customer_notification_update.php", () => {}, null, "fetch", null);
})

addEvent(".admin-notif", "click", (e) => {
  request("./app/Jobs/process_admin_notification_update.php", (data) => {
    location.href = data;
  }, "notif_id=" + e.target.dataset.id, "fetch", null, { "Content-Type": "application/x-www-form-urlencoded" });
}, "all")

addEvent("#profile-form", "submit", (e) => {
  e.preventDefault();
  disabled("#profile-btn", "disabled");

  request(SYSTEM_URL + "app/Jobs/process_account_details_update.php", () => {
  }, new FormData(e.target), "update", "#profile-btn");
})

addEvent("#profile-input", "change", (e) => {
  let formData = new FormData();
  formData.append("profile", e.target.files[0]);

  request(SYSTEM_URL + "app/Jobs/process_account_profile_upload.php", () => {
  }, formData, "update", null);
})

addEvent("#security-form", "submit", (e) => {
  e.preventDefault();
  disabled("#security-btn", "disabled");

  request(SYSTEM_URL + "app/Jobs/process_account_password_changed.php", () => {
    e.target.reset();
  }, new FormData(e.target), "update", "#security-btn");
})

addEvent("#gcash-form", "submit", (e) => {
  e.preventDefault();
  disabled("#gcash-btn", "disabled");

  request(SYSTEM_URL + "app/Jobs/process_gcash_acc_setup.php", () => {
    setTimeout(() => {
      location.reload();
    }, 1300);
  }, new FormData(e.target), "create", "#gcash-btn");
})

addEvent("#reply-form", "submit", (e) => {
  e.preventDefault();
  const replyBtn = document.querySelector("#reply-btn");
  disabled("#reply-btn", "disabled");
  replyBtn.textContent = "Sending...";

  request(SYSTEM_URL + "app/Jobs/process_message_reply.php", () => {
    replyBtn.textContent = "Send Reply";
    setTimeout(() => {
      location.reload();
    }, 1300);
  }, new FormData(e.target), "create", "#reply-btn");
})