/**
 * CareerForm.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, July 17, 2024 at 10:41 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/CareerForm.vue"
import bootstrap from "../bootstrap/CareerForm"

const app = createApp("careerform", AppComponent)
bootstrap(app)
app.mount()
