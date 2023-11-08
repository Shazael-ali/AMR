/**
 * InterestForm.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, November 8, 2023 at 10:14 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/InterestForm.vue"
import bootstrap from "../bootstrap/InterestForm"

const app = createApp("interestform", AppComponent)
bootstrap(app)
app.mount()
