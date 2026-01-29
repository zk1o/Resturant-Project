// عرض تفاصيل الوجبات في مودال Bootstrap
document.addEventListener("DOMContentLoaded", function () {

    // بيانات الوجبات
    const dishDetails = {
    1: { 
        name: "Burger ByteBite",
        description: "Double beef patty, cheddar cheese, fresh lettuce, and our special house sauce.",
        price: "25 SAR",
        image: "assets/img/Burger.jpg"
    },
    2: { 
        name: "Pizza",
        description: "Stone-baked mozzarella pizza with special tomato sauce and fresh basil.",
        price: "30 SAR",
        image: "assets/img/Pizza.jpg"
    },
    3: { 
        name: "Chicken Fries",
        description: "Crispy fries topped with seasoned chicken strips and melted cheese.",
        price: "18 SAR",
        image: "assets/img/chicken fries.jpg"
    },
    4: { 
        name: "Chicken Fettuccine",
        description: "Creamy pasta with mushrooms, parmesan, and grilled chicken.",
        price: "38 SAR",
        image: "assets/img/Chicken Fettuccine.jpg"
    },
    5: { 
        name: "Caesar Salad",
        description: "Fresh romaine, parmesan, croutons, and creamy Caesar dressing.",
        price: "20 SAR",
        image: "assets/img/Caesar salad.jpg"
    },
    6: { 
        name: "Fattoush Salad",
        description: "Mixed veggies, crispy bread, and pomegranate dressing.",
        price: "19 SAR",
        image: "assets/img/Fattoush salad.jpg"
    },
    7: { 
        name: "Mango Juice",
        description: "Fresh mango blend served cold.",
        price: "10 SAR",
        image: "assets/img/Mango juice.jpg"
    },
    8: { 
        name: "Cocktail",
        description: "Layered tropical fruit cocktail.",
        price: "12 SAR",
        image: "assets/img/cocktail.jpg"
    },
    9: { 
        name: "Orange Juice",
        description: "Freshly squeezed orange juice.",
        price: "10 SAR",
        image: "assets/img/orange juice.jpg"
    },
    10: { 
        name: "Soft Drinks",
        description: "Cold assorted soft drinks.",
        price: "5 SAR",
        image: "assets/img/soft drinks.jpg"
    }
};


    // التقاط زر التفاصيل
    const detailButtons = document.querySelectorAll(".show-detail");

    detailButtons.forEach(btn => {
        btn.addEventListener("click", function () {

            const id = this.dataset.id;
            const dish = dishDetails[id];

            if (dish) {
                // تعبئة بيانات المودال
                document.getElementById("dishModalLabel").textContent = dish.name;
                document.getElementById("dishDescription").textContent = dish.description;
                document.getElementById("dishPrice").textContent = dish.price;
                document.getElementById("dishImage").src = dish.image;


                // إظهار المودال
                const modal = new bootstrap.Modal(document.getElementById("dishModal"));
                modal.show();
            } 
            else {
                alert("Details not available.");
            }

        });
    });

});

// ==========================
// 2) التحقق من نموذج الحجز (Reservation Form Validation)
// ==========================

const reservationForm = document.getElementById("reservationForm");

if (reservationForm) {
  reservationForm.addEventListener("submit", function (e) {
    const name = document.getElementById("resName").value.trim();
    const email = document.getElementById("resEmail").value.trim();
    const phone = document.getElementById("resPhone").value.trim();
    const date = document.getElementById("resDate").value.trim();
    const time = document.getElementById("resTime").value.trim();
    const guests = document.getElementById("resGuests").value.trim();

    let errors = [];

    if (name === "") errors.push("Name is required.");
    
    if (email === "") {
      errors.push("Email is required.");
    } else {
      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailPattern.test(email)) {
        errors.push("Email format is not valid.");
      }
    }

    if (phone === "") {
      errors.push("Phone is required.");
    } else {
      const phonePattern = /^\d{8,15}$/; // أرقام فقط من 8 إلى 15 رقم
      if (!phonePattern.test(phone)) {
        errors.push("Phone must contain only digits (8-15 numbers).");
      }
    }

    if (date === "") errors.push("Date is required.");
    if (time === "") errors.push("Time is required.");

    if (guests === "" || Number(guests) < 1) {
      errors.push("Guests must be at least 1.");
    }

    if (errors.length > 0) {
      e.preventDefault(); // يمنع إرسال الفورم
      alert("Please fix the following:\n\n- " + errors.join("\n- "));
    } else {
      e.preventDefault(); // عشان ما يروح لصفحة ثانية (ما عندنا سيرفر)
      alert("Reservation submitted successfully! (Client-side validation only)");
    }
  });
}


const numbers = [1, 2, 3, 0, 4, 5];

for (let i = 0; i < numbers.length; i++) {
    if (numbers[i] == 0) {
        break;
    }
    console.log(numbers[i]);
}

