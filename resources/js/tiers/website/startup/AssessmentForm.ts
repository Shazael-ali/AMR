/**
 * AssessmentForm.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Monday, August 28, 2023 at 10:45 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/AssessmentForm.vue"
import bootstrap from "../bootstrap/AssessmentForm"

const app = createApp("assessmentform", AppComponent)
bootstrap(app)
app.mount()
