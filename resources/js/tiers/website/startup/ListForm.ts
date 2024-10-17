/**
 * ListForm.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, July 17, 2024 at 09:08 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ListForm.vue"
import bootstrap from "../bootstrap/ListForm"

const app = createApp("listform", AppComponent)
bootstrap(app)
app.mount()
