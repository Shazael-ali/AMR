/**
 * TypeList.vue Startup File
 *
 * @project Startup
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, January 28, 2025 at 10:50 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/TypeList.vue"
import bootstrap from "../bootstrap/TypeList"

const app = createApp("typelist", AppComponent)
bootstrap(app)
app.mount()
