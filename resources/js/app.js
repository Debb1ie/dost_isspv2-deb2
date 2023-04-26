import "./bootstrap";

import { createApp, h } from "vue";
import { createInertiaApp } from "@inertiajs/vue3";
import { ZiggyVue } from "../../vendor/tightenco/ziggy/dist/vue.m";

/* import the fontawesome core */
import { library } from "@fortawesome/fontawesome-svg-core";

/* import font awesome icon component */
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

/* import specific icons */
// import { faTwitterSquare } from "@fortawesome/free-brands-svg-icons";

import {
    faCircleArrowLeft,
    faBars,
    faGaugeHigh,
    faFile,
    faBook,
    faCaretDown,
    faSquarePlus,
    faMagnifyingGlass,
    faPen,
    faTrashCan,
    faCircleXmark,
    faCirclePlus,
    faCircleMinus

} from "@fortawesome/free-solid-svg-icons";

library.add(
    faCircleArrowLeft,
    faBars,
    faGaugeHigh,
    faFile,
    faBook,
    faCaretDown,
    faSquarePlus,
    faMagnifyingGlass,
    faPen,
    faTrashCan,
    faCircleXmark,
    faCirclePlus,
    faCircleMinus
);

const appName =
    window.document.getElementsByTagName("title")[0]?.innerText || "ISSP";

createInertiaApp({
    title: (title) => `${title} - ${appName}`,

    resolve: (name) => require(`./Pages/${name}.vue`),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue, Ziggy)
            .component("font-awesome-icon", FontAwesomeIcon)
            .mount(el);
    },
    progress: {
        color: "#4B5563",
    },
});
