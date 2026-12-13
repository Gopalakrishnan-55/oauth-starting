class Notification {
    constructor(title, subtitle, message, options = undefined) {
        if (typeof title === "undefined") {
            title = "";
        }
        if (typeof subtitle === "undefined") {
            subtitle = "";
        }
        if (typeof message === "undefined") {
            message = "";
        }
        this.title = title;
        this.subtitle = subtitle;
        this.message = message;
        this.options = {
            'placement': 'top-right'
        }
        this.options = { ...this.options, ...options };
        this.id = "toast_" + CryptoJS.MD5(Math.random() + "").toString();
        this.placement_vals = {
            "top-left": "top-0 start-0",
            "top-center": "top-0 start-50 tranlate-middle-x",
            "top-right": "top-0 end-0",
            "middle-left": "top-50 start-0 translate-middle-y",
            "middle-center": "top-50 start-50 translate-middle",
            "middle-right": "top-50 end-0 translate-middle-y",
            "bottom-left": "bottom-0 start-0",
            "bottom-center": "bottom-0 start-50 translate-middle-x",
            "bottom-right": "bottom-0 end-0"
        }
        this.domInit();
    }
    domInit() {
        this.placement_class = this.placement_vals[this.options.placement];
        if ($(`#toast-${this.options.placement}`).length == 0) {
            $("body").append(`
                    <div style="top:40px !important; right:10px !important;"  id="toast-${this.options.placement}" class="toast-container position-fixed ${this.placement_class}" >
                    </div>
                    `)
        }
    }

    show() {
        var toast_template = `
        <div class="toast ${this.options.bclr} rounded-4 label " id="${this.id}" role="alert" data-bs-delay="2000" aria-live="assertive" aria-atomic="true">
            <div class="toast-header ${this.options.bclr} rounded-top-4">
                <strong class="me-auto">${this.title}</strong>
                <small class="text-body-secondary">${this.subtitle}</small>
                <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
            ${this.message}
            </div>
        </div>
        `;
        var toasts = `
       <div class="toast ${this.options.bclr} shadow-lg" id="${this.id}" role="alert" data-bs-delay="2000"  aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                      ${this.message}
                </div>
                <button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
       </div>
        `
        $(`#toast-${this.options.placement}`).append(toast_template);

        var toast = new bootstrap.Toast($(`#${this.id}`), this.options);

        $(`#${this.id}`).on("hidden.bs.toast", function () {
            $(`#${this.id}`).remove();

        });
        console.log(toast)
        toast.show()
    }
    static notify(opt = "Notice", time = "now", error = "", bclr = "theme-primary") {
        let toast = new Notification(opt, time, error, { "bclr": bclr });
        toast.show();
    }

}

