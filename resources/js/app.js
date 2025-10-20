import Swal from "sweetalert2";
// import ApexCharts from "apexcharts";

// Mantener SweetAlert2 solo para modales de confirmación grandes
const Toast = Swal.mixin({
    toast: true,
    position: "top-end",
    showConfirmButton: false,
    timer: 5000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener("mouseenter", Swal.stopTimer);
        toast.addEventListener("mouseleave", Swal.resumeTimer);
    },
});

document.addEventListener('livewire:init', () => {
    // Declarar evento alert para ser lanzado desde livewire
    // Usando sistema nativo (dispara evento window)
    Livewire.on("alert", function (data) {
        window.dispatchEvent(new CustomEvent('notify', {
            detail: {
                message: data[0].text || data[0].title,
                type: data[0].icon
            }
        }));
    });

    Livewire.on("toast", function (data) {
        window.dispatchEvent(new CustomEvent('notify', {
            detail: {
                message: data[0].title,
                type: data[0].icon
            }
        }));
    });

    Livewire.on("showMessage", function (data) {
        let element = document.getElementById(data[0].element);
        element.innerHTML = data[0].msg;
        element.classList.remove("hidden");
        setTimeout(() => {
            element.classList.add("hidden");
        }, 4000);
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
