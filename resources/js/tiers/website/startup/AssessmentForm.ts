/**
 * AssessmentForm.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Tuesday, July 9, 2024 at 04:22 PM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/AssessmentForm.vue"
import bootstrap from "../bootstrap/AssessmentForm"

const app = createApp("assessmentform", AppComponent)
bootstrap(app)
app.mount()
