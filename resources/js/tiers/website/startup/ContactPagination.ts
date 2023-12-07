/**
 * ContactPagination.vue Startup File
 *
 * @project AMR
 * @company Codendot <https://codendot.com>
 * @author Jawdat Sobh <jawdat@codendot.com>
 * @since Thursday, December 7, 2023 at 09:13 AM GMT+2
 *
 */

import { createApp } from "@/lib/app"
import AppComponent from "../apps/ContactPagination.vue"
import bootstrap from "../bootstrap/ContactPagination"

const app = createApp("contactpagination", AppComponent)
bootstrap(app)
app.mount()
