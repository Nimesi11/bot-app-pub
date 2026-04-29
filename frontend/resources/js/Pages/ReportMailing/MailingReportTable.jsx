import styled from "styled-components";
import {MailingHistoriesTable} from "./MailingHistoriesTable.jsx";

const HeaderContainer = styled.div.attrs({
    className: 'mb-3'
})``

export function MailingReportTable({ data }) {
    return (
        data.map(( item, index ) => {
            return <div key={index}>
                <HeaderContainer><b>{item.mailingName}</b></HeaderContainer>
                <MailingHistoriesTable mailingHistories={item.histories}/>
            </div>
        })
    );
}