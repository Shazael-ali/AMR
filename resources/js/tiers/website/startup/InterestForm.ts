/**
 * InterestForm.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Friday, April 19, 2024 at 09:19 AM GMT+3
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/InterestForm.vue"
import bootstrap from "../bootstrap/InterestForm"

const app = createApp("interestform", AppComponent)
bootstrap(app)
app.mount()
