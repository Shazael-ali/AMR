/**
 * layout.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, November 1, 2024 at 01:49 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/layout.vue"
import bootstrap from "../bootstrap/layout"

const app = createApp("layout", AppComponent)
bootstrap(app)
app.mount()
