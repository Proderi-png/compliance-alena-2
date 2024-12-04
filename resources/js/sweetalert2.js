import Swal from "sweetalert2";
// import ApexCharts from "apexcharts";

const Toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener("mouseenter", Swal.stopTimer);
        toast.addEventListener("mouseleave", Swal.resumeTimer);
    },
});

// Declarar evento alert para ser lanzado desde livewire
Livewire.on("alert", function (data) {
    Swal.fire({
        title: data.title,
        text: data.text,
        icon: data.icon,
        confirmButtonText: "Okey",
        customClass: {
            confirmButton: "btn",
            cancelButton: "btn btn-accent",
        },
        buttonsStyling: false,
    });
});

Livewire.on("toast", function (data) {
    Toast.fire({
        title: data.title,
        icon: data.icon,
    });
});

Livewire.on("showMessage", function (data) {
    let element = document.getElementById(data.element);
    element.innerHTML = data.msg;
    element.classList.remove("hidden");
    setTimeout(() => {
        element.classList.add("hidden");
    }, 2000);
});

Livewire.hook("component.initialized", () => {
    console.log("componente livewire inicializado");
});

Livewire.hook("element.updated", (el, component) => {
    console.log("elementos actualizados livewire");
    // console.log(component);
    // Alpine.initializeComponent();
});
