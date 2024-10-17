/**
 * Map.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, October 17, 2024 at 12:20 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/Map.vue"
import bootstrap from "../bootstrap/Map"

const app = createApp("map", AppComponent)
bootstrap(app)
app.mount()
