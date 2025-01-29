/**
 * CountUp.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, January 28, 2025 at 10:50 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/CountUp.vue"
import bootstrap from "../bootstrap/CountUp"

const app = createApp("countup", AppComponent)
bootstrap(app)
app.mount()
