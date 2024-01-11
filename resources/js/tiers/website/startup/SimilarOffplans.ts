/**
 * SimilarOffplans.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Wednesday, November 8, 2023 at 10:57 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/SimilarOffplans.vue"
import bootstrap from "../bootstrap/SimilarOffplans"

const app = createApp("similaroffplans", AppComponent)
bootstrap(app)
app.mount()
