/**
 * Newsletter.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, July 16, 2024 at 02:59 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Newsletter.vue"
import bootstrap from "../bootstrap/Newsletter"

const app = createApp("newsletter", AppComponent)
bootstrap(app)
app.mount()
