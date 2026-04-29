import styled from "styled-components";


const FlexContainer = styled.div.attrs({
    className: 'd-flex flex-row mb-3'
})``

const DefaultContainer = styled.div.attrs({
    className: 'mb-3',
    style: {
        marginLeft: '10px',
        marginRight: '10px',
    },

})``


export function ReferralPageHeader() {

    return <>
        <FlexContainer>
            <DefaultContainer>
                <link/>
                <a href="/referral-system/levels" target={"_blank"}><h4>Уровни реферальной системы</h4></a>
            </DefaultContainer>
            <DefaultContainer>
                <a href="/referral-system/actions" target={"_blank"}><h4>События реферальной системы</h4></a>
            </DefaultContainer>
        </FlexContainer>
    </>;
}