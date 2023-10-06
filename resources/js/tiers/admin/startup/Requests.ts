/**
 * Requests.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, September 29, 2023 at 10:03 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Requests.vue"
import bootstrap from "../bootstrap/Requests"

const app = createApp("requests", AppComponent)
bootstrap(app)
app.mount()
