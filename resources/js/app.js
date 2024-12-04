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
document.addEventListener('livewire:init', () => {
    // Declarar evento alert para ser lanzado desde livewire
    Livewire.on("alert", function (data) {
        Swal.fire({
            title: data[0].title,
            text: data[0].text,
            icon: data[0].icon,
            confirmButtonText: "Okey",
            customClass: {
                confirmButton: "btn btn btn-primary",
                cancelButton: "btn btn-neutral",
            },
            buttonsStyling: false,
        });
    });

    Livewire.on("toast", function (data) {
        Toast.fire({
            title: data[0].title,
            icon: data[0].icon,
        });
    });

    Livewire.on("showMessage", function (data) {
        let element = document.getElementById(data[0].element);
        element.innerHTML = data[0].msg;
        element.classList.remove("hidden");
        setTimeout(() => {
            element.classList.add("hidden");
        }, 2000);
    });

    Livewire.hook("component.initialized", () => {
        // console.log("componente livewire inicializado");
    });

    Livewire.hook("element.updated", (el, component) => {
        // console.log("elementos actualizados livewire");
        // console.log(component);
        // Alpine.initializeComponent();
    });
});
