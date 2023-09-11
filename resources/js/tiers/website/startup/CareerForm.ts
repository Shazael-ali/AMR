/**
 * CareerForm.vue Startup File
 *
 * @project amr
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, September 11, 2023 at 10:02 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/CareerForm.vue"
import bootstrap from "../bootstrap/CareerForm"

const app = createApp("careerform", AppComponent)
bootstrap(app)
app.mount()
