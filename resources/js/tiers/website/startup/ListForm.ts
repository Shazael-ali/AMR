/**
 * ListForm.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, December 13, 2023 at 02:02 PM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ListForm.vue"
import bootstrap from "../bootstrap/ListForm"

const app = createApp("listform", AppComponent)
bootstrap(app)
app.mount()
