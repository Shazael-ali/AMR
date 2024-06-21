/**
 * TypeList.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, May 31, 2024 at 10:47 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/TypeList.vue"
import bootstrap from "../bootstrap/TypeList"

const app = createApp("typelist", AppComponent)
bootstrap(app)
app.mount()
