import {Filter} from "./Filter.jsx";
import {MailingReportTable} from "./MailingReportTable.jsx"
import {Button} from "react-bootstrap";
import {useState} from "react";

export function MailingReportPage({data, csrfToken}) {
    const [filterBot, setFilterBot] = useState(-1);
    const [filterMailing, setMailing] = useState(-1);
    const [filterDateTo, setDateTo] = useState("");
    const [filterDateFrom, setDateFrom] = useState("");

    const [showReport, setShowReport] = useState(false);
    const [report, setReport] = useState([]);

    const filters = {
        bots: data.bots,
        mailings: data.mailings,
    };

    const sendRequest = () => {
        fetch('/reports/mailings/histories', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                '_token': csrfToken,
                'bot': filterBot,
                'mailing': filterMailing,
                'dateTo': filterDateTo,
                'dateFrom': filterDateFrom,
            }),
        })
            .then(res => res.json())
            .then(data => {
                setReport(data.data)
                setShowReport(true)
            })
            .catch(err => {
                console.log(err.message)
            })
    }

    return <>
        <Filter
            filters={filters}
            setFilterBot={setFilterBot}
            setDateTo={setDateTo}
            setDateFrom={setDateFrom}
            setMailing={setMailing}
            selectBot={filterBot}
        />
        <Button onClick={sendRequest}>Показать</Button>
        <br></br>
        <br></br>

        {
            showReport && <MailingReportTable data={report} />
        }
        <br/><br/>
    </>;
}